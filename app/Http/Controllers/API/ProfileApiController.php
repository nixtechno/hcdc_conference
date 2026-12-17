<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Temp_profile;
use App\Models\Invoice;
use App\Models\Delegate_cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProfileApiController extends Controller
{
    private $prices;
    private $exchangeRate;
    private $trackingCode;

    /**
     * Create profile registration
     */
    public function create(Request $request)
    {
        try {
            // Validate the request
            $validator = $this->validateRequest($request);
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Load prices and exchange rate
            $this->loadPrices();
            $this->exchangeRate = $this->getExchangeRate();
            $this->trackingCode = $this->generateTrackingCode();

            DB::beginTransaction();

            // Extract request data
            $country = $request->input('location');
            $passType = $request->input('type');

            // Handle file uploads for SPEAKER type
            $uploadedFiles = [];
            if ($passType === 'SPEAKER') {
                $uploadedFiles = $this->handleSpeakerFiles($request);
            }

            // Handle file uploads for MEDIA type
            if ($passType === 'MEDIA') {
                $uploadedFiles = $this->handleMediaFiles($request);
            }

            // Create profiles and collect IDs
            $profileIds = $this->createProfiles($request, $country, $passType);

            // Create delegate cart items
            $this->createDelegateCarts($request, $profileIds);

            // Prepare response data
            $responseData = $this->prepareResponseData(
                $request,
                $country,
                $passType,
                $profileIds
            );

            DB::commit();

            // Send emails (after commit to ensure data is saved)
            $this->sendNotificationEmails($request, $passType, $profileIds[0]);

            // Return appropriate response based on payment method
            return $this->buildResponse($request, $responseData, $passType);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Profile creation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate incoming request
     */
    private function validateRequest(Request $request)
    {
        $rules = [
            'g-recaptcha-response' => 'required',
            'location' => 'required|string',
            'type' => 'required|in:VIP,DELEGATE,VISITOR,SPEAKER,MEDIA,NGA,FPBM',
            'organisation' => 'required|string|max:255',
            'firstname' => 'required|array|min:1',
            'firstname.*' => 'required|string|max:255',
            'lastname' => 'required|array',
            'lastname.*' => 'required|string|max:255',
            'email' => 'required|array',
            'email.*' => 'required|email|max:255',
            'title' => 'required|array',
            'title.*' => 'required|string|max:50',
            'position' => 'required|array',
            'position.*' => 'nullable|string|max:255',
            'contactnumber' => 'required|array',
            'contactnumber.*' => 'required|string|max:20',
            'twitter' => 'nullable|array',
            'facebook' => 'nullable|array',
            'linkedin' => 'nullable|array',
            'bankk' => 'required|in:bank,card,pre_register',
        ];

        // Additional validation for SPEAKER
        if ($request->input('type') === 'SPEAKER' || $request->input('speaker_apply') == '2') {
            $rules['bio'] = 'required|string';
            $rules['abstractq'] = 'required|string';
            $rules['sponsor_profile'] = 'nullable|file|mimes:pdf|max:2048';
            $rules['sponsor_ad'] = 'nullable|file|mimes:pdf|max:5048';
            $rules['sponsor_video'] = 'nullable|file|mimes:pdf|max:4048';
        }

        // Additional validation for MEDIA
        if ($request->input('type') === 'MEDIA') {
            $rules['media_id'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:1024';
        }

        // Additional validation for NGA
        if ($request->input('type') === 'NGA') {
            $rules['nga_track'] = 'required|string';
        }

        return Validator::make($request->all(), $rules);
    }

    /**
     * Load prices from database
     */
    private function loadPrices()
    {
        $priceData = DB::table('prices')
            ->select('item', 'amount', 'status')
            ->whereIn('item', ['DELEGATE', 'VIP', 'VISITOR', 'FPBM', 'NGA'])
            ->get()
            ->keyBy('item');

        $this->prices = [
            'DELEGATE' => $priceData->get('DELEGATE')->amount ?? 0,
            'VIP' => $priceData->get('VIP')->amount ?? 0,
            'VISITOR' => $priceData->get('VISITOR')->amount ?? 0,
            'FPBM' => $priceData->get('FPBM')->amount ?? 0,
            'NGA' => $priceData->get('NGA')->amount ?? 0,
        ];
    }

    /**
     * Get latest exchange rate
     */
    private function getExchangeRate()
    {
        return DB::table('exchange_rate')
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->value('rate') ?? 1;
    }

    /**
     * Generate unique tracking code
     */
    private function generateTrackingCode()
    {
        $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
        $code = '';
        $alphaLength = strlen($alphabet) - 1;

        for ($i = 0; $i < 18; $i++) {
            $code .= $alphabet[rand(0, $alphaLength)];
        }

        return $code;
    }

    /**
     * Handle file uploads for SPEAKER type
     */
    private function handleSpeakerFiles(Request $request)
    {
        $uploadedFiles = [];

        if ($request->hasFile('sponsor_profile')) {
            $uploadedFiles['sponsor_profile'] = $this->uploadFile(
                $request->file('sponsor_profile'),
                'sponsor',
                'spr_prof_'
            );
        }

        if ($request->hasFile('sponsor_ad')) {
            $uploadedFiles['sponsor_ad'] = $this->uploadFile(
                $request->file('sponsor_ad'),
                'sponsor',
                'spr_ad_'
            );
        }

        if ($request->hasFile('sponsor_video')) {
            $uploadedFiles['sponsor_video'] = $this->uploadFile(
                $request->file('sponsor_video'),
                'sponsor',
                'spr_vid_'
            );
        }

        return $uploadedFiles;
    }

    /**
     * Handle file uploads for MEDIA type
     */
    private function handleMediaFiles(Request $request)
    {
        $uploadedFiles = [];

        if ($request->hasFile('media_id')) {
            $uploadedFiles['media_id'] = $this->uploadFile(
                $request->file('media_id'),
                'media',
                'media_id_'
            );
        }

        return $uploadedFiles;
    }

    /**
     * Upload file and store metadata
     */
    private function uploadFile($file, $folder, $prefix)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = $prefix . $this->trackingCode . '.' . $extension;

        // Store file using Laravel's storage system
        $path = $file->storeAs("fileuploads/{$folder}", $filename, 'public');

        // Store file metadata
        DB::table('images')->insert([
            'title' => $filename,
            'path' => $folder,
            'size' => $file->getSize(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return [
            'filename' => $filename,
            'path' => $path,
            'size' => $file->getSize()
        ];
    }

    /**
     * Create profiles for all attendees
     */
    private function createProfiles(Request $request, $country, $passType)
    {
        $profileIds = [];
        $firstnames = $request->input('firstname');
        $lastnames = $request->input('lastname');

        foreach ($firstnames as $key => $firstname) {
            // Skip if both names are NULL string
            if ($firstname === 'NULL' || $lastnames[$key] === 'NULL') {
                continue;
            }

            // Determine final pass type
            $finalPassType = $passType;
            if ($request->input('speaker_apply') == '2') {
                $finalPassType = 'SPEAKER';
            }

            // Create profile
            $profile = new Temp_profile();
            $profile->title = $request->input('title')[$key] ?? '';
            $profile->firstname = $firstname;
            $profile->lastname = $lastnames[$key];
            $profile->email = $request->input('email')[$key];
            $profile->type = $finalPassType;
            $profile->organisation = $request->input('organisation');
            $profile->position = $request->input('position')[$key] ?? '';
            $profile->contactnumber = $request->input('contactnumber')[$key];
            $profile->approval = 0;
            $profile->location = $country;
            $profile->badge_count = 0;
            $profile->twitter = $request->input('twitter')[$key] ?? '';
            $profile->facebook = $request->input('facebook')[$key] ?? '';
            $profile->linkedin = $request->input('linkedin')[$key] ?? '';

            // Speaker specific fields
            if ($finalPassType === 'SPEAKER') {
                $profile->bio = $request->input('bio');
                $profile->abstractq = $request->input('abstractq');
            }

            $profile->project_id = env('PROJECT_ID');
            $profile->tracking_code = $this->trackingCode;
            $profile->save();

            $profileIds[] = $profile->id;

            // Update NGA code if applicable
            if ($passType === 'NGA') {
                DB::table('codes')
                    ->where('generated_code', $request->input('nga_track'))
                    ->update(['VIP' => 1]);
            }

            // Create invoice for paid types
            if (in_array($passType, ['VIP', 'DELEGATE', 'VISITOR', 'NGA'])) {
                $this->createInvoice($profile, $country, $passType, $request->input('bankk'));
            }
        }

        return $profileIds;
    }

    /**
     * Create invoice for profile
     */
    private function createInvoice($profile, $country, $passType, $paymentMethod)
    {
        $currency = $this->getCurrency($country, $passType);
        $amount = $this->calculatePrice($country, $passType);

        $invoice = new Invoice();
        $invoice->profile_id = $profile->id;
        $invoice->tracking_code = $profile->tracking_code;
        $invoice->amount = $amount;
        $invoice->currency = $currency;
        $invoice->status = 'not confirmed';
        $invoice->description = $paymentMethod;
        $invoice->vat = '';
        $invoice->save();
    }

    /**
     * Create delegate cart items
     */
    private function createDelegateCarts(Request $request, $profileIds)
    {
        $firstnames = $request->input('firstname');

        foreach ($firstnames as $key => $firstname) {
            if ($firstname === 'NULL') {
                continue;
            }

            $profileId = $profileIds[$key] ?? $profileIds[0];

            // NCDMB Event
            if (($request->input('ncdmb')[$key] ?? null) === 'ncdmb') {
                $this->createDelegateCartItem(
                    'ncdmb',
                    'Drinks Reception in Honour of NUPRC CEO State House',
                    450,
                    $profileId
                );
            }

            // DPR Event
            if (($request->input('dpr')[$key] ?? null) === 'dpr') {
                $this->createDelegateCartItem(
                    'dpr',
                    'NGA Gala Dinner & Awards Abuja Continental Hotel',
                    0,
                    $profileId
                );
            }

            // NNPC Event
            if (($request->input('nnpc')[$key] ?? null) === 'nnpc') {
                $this->createDelegateCartItem(
                    'nncp',
                    'NNPC Board Chairman\'s Dinner for CEOs and Directors Transcorp Hilton Hotel',
                    500,
                    $profileId
                );
            }

            // FPBM Event
            if (($request->input('fpbm')[$key] ?? null) === 'fpbm') {
                $this->createDelegateCartItem(
                    'fpbm',
                    'Female-Powered Breakfast Meeting Niger Hall, ICC, Abuja',
                    $this->prices['FPBM'],
                    $profileId
                );
            }
        }
    }

    /**
     * Create single delegate cart item
     */
    private function createDelegateCartItem($name, $description, $amount, $profileId)
    {
        $cart = new Delegate_cart();
        $cart->name = $name;
        $cart->profile_id = $profileId;
        $cart->description = $description;
        $cart->amount = $amount;
        $cart->tracking_code = $this->trackingCode;
        $cart->save();
    }

    /**
     * Calculate price based on location and pass type
     */
    private function calculatePrice($country, $passType)
    {
        $basePrice = $this->prices[$passType] ?? 0;

        // Apply exchange rate for Nigeria
        if ($country === 'Nigeria' && in_array($passType, ['VIP', 'DELEGATE', 'NGA'])) {
            return $basePrice * $this->exchangeRate;
        }

        return $basePrice;
    }

    /**
     * Get currency based on country and pass type
     */
    private function getCurrency($country, $passType)
    {
        // VISITOR pass is always in local currency (NGN for Nigeria-based event)
        if ($passType === 'VISITOR') {
            return 'NGN';
        }

        // VIP determines currency based on location
        if ($passType === 'VIP') {
            return $country === 'Nigeria' ? 'NGN' : 'USD';
        }

        // Default logic
        return $country === 'Nigeria' ? 'NGN' : 'USD';
    }

    /**
     * Calculate pass type totals
     */
    private function calculatePassTypeTotals($country, $passType, $quantity)
    {
        $basePrice = $this->prices[$passType] ?? 0;
        $subTotal = 0;

        // Calculate subtotal based on location and type
        if ($country === 'Nigeria' && in_array($passType, ['VIP', 'DELEGATE', 'NGA'])) {
            $subTotal = ($basePrice * $quantity) * $this->exchangeRate;
        } else {
            $subTotal = $basePrice * $quantity;
        }

        $vat = $subTotal * 0.075;
        $total = $subTotal + $vat;
        $cardTotal = $total * 100; // Convert to cents for payment processors

        return [
            'sub_total' => round($subTotal, 2),
            'vat' => round($vat, 2),
            'total' => round($total, 2),
            'card_total' => round($cardTotal, 2),
            'unit_price' => round($basePrice, 2),
            'quantity' => $quantity
        ];
    }

    /**
     * Calculate delegate cart totals
     */
    private function calculateDelegateCartTotals($country)
    {
        $cartItems = DB::table('delegate_carts')
            ->where('tracking_code', $this->trackingCode)
            ->get();

        if ($cartItems->isEmpty()) {
            return [
                'cart_sub_total' => 0,
                'cart_vat' => 0,
                'cart_gtotal' => 0,
                'cart_card' => 0,
                'items' => []
            ];
        }

        $subTotal = $cartItems->sum('amount');

        // Apply exchange rate for Nigeria
        if ($country === 'Nigeria') {
            $subTotal = $subTotal * $this->exchangeRate;
        }

        $vat = $subTotal * 0.075;
        $total = $subTotal + $vat;
        $cardTotal = $total * 100;

        // Get itemized cart
        $itemizedCart = $this->getCartItemsSummary($country);

        return [
            'cart_sub_total' => round($subTotal, 2),
            'cart_vat' => round($vat, 2),
            'cart_gtotal' => round($total, 2),
            'cart_card' => round($cardTotal, 2),
            'items' => $itemizedCart
        ];
    }

    /**
     * Get cart items summary
     */
    private function getCartItemsSummary($country)
    {
        $cartItems = DB::table('delegate_carts')
            ->select(
                'name',
                'description',
                'amount',
                DB::raw('SUM(amount) as total_sales'),
                DB::raw('COUNT(name) as quantity')
            )
            ->where('tracking_code', $this->trackingCode)
            ->groupBy('name', 'amount', 'description')
            ->get();

        $summary = [];
        foreach ($cartItems as $item) {
            $unitAmount = $item->amount;

            if ($country === 'Nigeria') {
                $unitAmount = $unitAmount * $this->exchangeRate;
            }

            $subAmount = $unitAmount * $item->quantity;

            $summary[] = [
                'name' => $item->description,
                'quantity' => $item->quantity,
                'unit_amount' => round($unitAmount, 2),
                'sub_amount' => round($subAmount, 2)
            ];
        }

        return $summary;
    }

    /**
     * Get user summary for payment
     */
    private function getUserSummary(Request $request, $country, $passType)
    {
        $summary = [];
        $firstnames = $request->input('firstname');
        $lastnames = $request->input('lastname');
        $emails = $request->input('email');
        $contactNumbers = $request->input('contactnumber');

        $unitPrice = $this->calculatePrice($country, $passType);

        foreach ($firstnames as $key => $firstname) {
            if ($firstname === 'NULL' || $lastnames[$key] === 'NULL') {
                continue;
            }

            $summary[] = [
                'firstname' => $firstname,
                'lastname' => $lastnames[$key],
                'email' => $emails[$key],
                'pass_type' => $passType,
                'quantity' => 1,
                'price' => round($unitPrice, 2),
                'organisation' => $request->input('organisation'),
                'contactnumber' => $contactNumbers[$key]
            ];
        }

        return $summary;
    }

    /**
     * Prepare complete response data
     */
    private function prepareResponseData(Request $request, $country, $passType, $profileIds)
    {
        $quantity = count(array_filter($request->input('firstname'), fn($name) => $name !== 'NULL'));

        $location = $this->determineLocation($country, $passType);
        $currency = $this->getCurrency($country, $passType);

        return [
            'tracking_code' => $this->trackingCode,
            'registration_type' => $passType,
            'location' => $location,
            'currency' => $currency,
            'date' => now()->format('Y-m-d H:i:s'),
            'profile_ids' => $profileIds,
            'pass_totals' => $this->calculatePassTypeTotals($country, $passType, $quantity),
            'cart_totals' => $this->calculateDelegateCartTotals($country),
            'user_summary' => $this->getUserSummary($request, $country, $passType),
            'exchange_rate' => $this->exchangeRate
        ];
    }

    /**
     * Determine location for pass
     */
    private function determineLocation($country, $passType)
    {
        if ($passType === 'VIP') {
            return $country;
        } elseif ($passType === 'VISITOR') {
            return 'Nigeria';
        } else {
            return $country;
        }
    }

    /**
     * Send notification emails
     */
    private function sendNotificationEmails(Request $request, $passType, $profileId)
    {
        try {
            $user = Temp_profile::find($profileId);

            if (!$user) {
                return;
            }

            $userData = $user->toArray();

            // Send speaker registration email
            if ($request->input('speaker_apply') == '2') {
                Mail::send('emails.speaker_reg', $userData, function ($message) use ($userData) {
                    $message->to($userData['email']);
                    $message->subject('NIES 2026 SPEAKER REGISTRATION');
                });
                return;
            }

            // Send media registration email
            if ($passType === 'MEDIA') {
                Mail::send('emails.media_reg', $userData, function ($message) use ($userData) {
                    $message->to($userData['email']);
                    $message->subject('NIES 2026 MEDIA REGISTRATION');
                });
                return;
            }

            // Send bank payment email
            if ($request->input('bankk') === 'bank') {
                Mail::send('emails.fix', $userData, function ($message) use ($userData) {
                    $message->to($userData['email']);
                    $message->subject('NIES 2026 REGISTRATION');
                });
            }

        } catch (\Exception $e) {
            Log::error('Email sending failed', [
                'profile_id' => $profileId,
                'error' => $e->getMessage()
            ]);
            // Don't throw exception - email failure shouldn't break registration
        }
    }

    /**
     * Build API response based on payment method
     */
    private function buildResponse(Request $request, $responseData, $passType)
    {
        $paymentMethod = $request->input('bankk');

        // Speaker application response
        if ($request->input('speaker_apply') == '2') {
            return response()->json([
                'success' => true,
                'message' => 'Speaker application submitted successfully',
                'data' => $responseData
            ], 201);
        }

        // Media registration response
        if ($passType === 'MEDIA') {
            return response()->json([
                'success' => true,
                'message' => 'Media registration submitted successfully',
                'data' => $responseData
            ], 201);
        }

        // Bank payment response
        if ($paymentMethod === 'bank') {
            return response()->json([
                'success' => true,
                'message' => 'Registration completed. Please proceed with bank payment.',
                'payment_method' => 'bank',
                'data' => $responseData
            ], 201);
        }

        // Card payment response
        if ($paymentMethod === 'card') {
            return response()->json([
                'success' => true,
                'message' => 'Registration completed. Please proceed to payment.',
                'payment_method' => 'card',
                'data' => $responseData
            ], 201);
        }

        // Pre-registration response
        return response()->json([
            'success' => true,
            'message' => 'Pre-registration completed successfully',
            'payment_method' => 'pre_register',
            'data' => $responseData,
            'social_share' => [
                'url' => 'https://reg.nigeriaenergysummit.com/social_media.jpg',
                'title' => 'Nigeria International Energy Summit 2026'
            ]
        ], 201);
    }
  
  


}

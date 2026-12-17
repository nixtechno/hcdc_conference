<?php


namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Temp_profile;
use App\Models\SiteAuthController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Arr;
use Auth;
use Mail;
use PDF;

class CodeAuthApiController extends Controller
{
   public function codeAuthApi(Request $request)
  {
    // Validate request
    $validator = Validator::make($request->all(), [
        'genCode' => 'required|string',
        'g-recaptcha-response' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    $code = $request->input('genCode');
    $nga_code = substr($code, 0, 3);

    // If NGA code
    if ($nga_code === "NGA") {
        return response()->json([
            'status' => false,
            'message' => 'NGA Codes are not validated here. Please go to https://reg.nigeriaenergysummit.com',
            'redirect_url' => 'https://reg.nigeriaenergysummit.com'
        ]);
    }

    // Check if code exists
    $isthere = DB::table('codes')->where('generated_code', $code)->count();

    if ($isthere != 1) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid Token'
        ], 404);
    }

    // Check if temp_profiles exist
    $existingProfilesCount = DB::table('temp_profiles')->where('tracking_code', $code)->count();

    if ($existingProfilesCount >= 1) {
        $profiles = DB::table('temp_profiles')->where('tracking_code', $code)->get();
        return response()->json([
            'status' => true,
            'message' => 'Profiles retrieved successfully',
            'data' => $profiles
        ]);
    }

    // If temp_profiles do not exist, create them based on code quantities
    $codeData = DB::table('codes')->where('generated_code', $code)->get();
    $summy = [];

    foreach ($codeData as $grabqty) {
        $summy[] = [
            'vip' => $grabqty->vip,
            'exhibitor' => $grabqty->exhibitor,
            'speaker' => $grabqty->speaker,
            'delegate' => $grabqty->delegate,
            'media' => $grabqty->media,
            'visitor' => $grabqty->visitor,
            'guest' => $grabqty->guest,
            'diplomat' => $grabqty->diplomat
        ];
    }

    $types = ['vip', 'exhibitor', 'speaker', 'delegate', 'diplomat', 'guest', 'media', 'visitor'];
    
    foreach ($types as $type) {
        foreach ($summy as $item) {
            for ($i = 0; $i < $item[$type]; $i++) {
                DB::table('temp_profiles')->insert([
                    'type' => $type,
                    'project_id' => 2,
                    'tracking_code' => $code,
                ]);
            }
        }
    }

    // Fetch the newly created profiles
    $profiles = DB::table('temp_profiles')->where('tracking_code', $code)->get();

    return response()->json([
        'status' => true,
        'message' => 'Profiles created successfully',
        'data' => $profiles
    ]);
  }
  
  
  
  public function ihaveacodeApi(Request $request)
    {
        // Validate input (basic validation for arrays)
        $request->validate([
            'firstname' => 'required|array',
            'lastname' => 'required|array',
            'title' => 'required|array',
            'type' => 'nullable|array',
            'email' => 'nullable|array',
            'organisation' => 'nullable|array',
            'contactnumber' => 'nullable|array',
            'position' => 'nullable|array',
            'user_id' => 'required|array',
            'twitter' => 'nullable|array',
            'facebook' => 'nullable|array',
            'linkedin' => 'nullable|array',
            'abstractq' => 'nullable|array',
            'bio' => 'nullable|array',
            'codegen' => 'required|string',
        ]);

        $updatedProfiles = [];

        foreach ($request->input('firstname') as $key => $value) {
            $lastname = $request->input('lastname')[$key] ?? null;
            if ($value && $lastname !== 'NULL') {
                $userId = (int) $request->input('user_id')[$key];

                $updateData = [
                    'firstname' => $value,
                    'lastname' => $lastname,
                    'title' => $request->input('title')[$key] ?? null,
                    'contactnumber' => $request->input('contactnumber')[$key] ?? null,
                    'email' => $request->input('email')[$key] ?? null,
                    'organisation' => $request->input('organisation')[$key] ?? null,
                    'type' => $request->input('type')[$key] ?? null,
                    'twitter' => $request->input('twitter')[$key] ?? null,
                    'facebook' => $request->input('facebook')[$key] ?? null,
                    'linkedin' => $request->input('linkedin')[$key] ?? null,
                    'position' => $request->input('position')[$key] ?? null,
                    'abstractq' => $request->input('abstractq')[$key] ?? null,
                    'bio' => $request->input('bio')[$key] ?? null,
                ];

                DB::table('temp_profiles')
                    ->where('id', $userId)
                    ->update($updateData);

                $updatedProfiles[] = array_merge(['user_id' => $userId], $updateData);
            }
        }

        $trackingCode = $request->input('codegen');

        // Fetch all profiles for this tracking code with firstname filled
        $profiles = DB::table('temp_profiles')
            ->where('tracking_code', $trackingCode)
            ->whereNotNull('firstname')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Profiles updated successfully',
            'tracking_code' => $trackingCode,
            'updated_count' => count($updatedProfiles),
            'profiles' => $request->all(),
        ]);
    }
  
  
  
  public function saveFinalApi(Request $request)
      {
          $request->validate([
              'codegen' => 'required|string',
          ]);

          $code = $request->input('codegen');

          $tempProfiles = DB::table('temp_profiles')
              ->where('tracking_code', $code)
              ->whereNotNull('firstname')
              ->get();

          if ($tempProfiles->isEmpty()) {
              return response()->json([
                  'status' => false,
                  'message' => 'No profiles found for this tracking code.'
              ], 404);
          }

          // Prepare data for insertion into profiles table
          $profilesToInsert = $tempProfiles->map(function($p) use ($code) {
              return [
                  'project_id' => $p->project_id,
                  'firstname' => $p->firstname,
                  'lastname' => $p->lastname,
                  'email' => $p->email,
                  'contactnumber' => $p->contactnumber,
                  'type' => $p->type,
                  'badge_count' => 0,
                  'approval' => 1,
                  'title' => $p->title,
                  'position' => $p->position,
                  'organisation' => $p->organisation,
                  'tracking_code' => $code,
                  'twitter' => $p->twitter,
                  'facebook' => $p->facebook,
                  'linkedin' => $p->linkedin,
                  'temp_profile_id' => $p->id,
                  'bio' => $p->bio,
                  'abstractq' => $p->abstractq,
                  'created_at' => now(),
                  'updated_at' => now(),
              ];
          })->toArray();

          DB::table('profiles')->insert($profilesToInsert);

          // Send emails with QR codes
          foreach ($tempProfiles as $temp) {
              $user = Temp_profile::find($temp->id)->toArray();
              try {
                  $qrCode = QrCode::size(200)->generate($user['tracking_code']);
                  $base64QRCode = base64_encode($qrCode);

                  $mailData = [
                      'name' => $user['title'].' '.$user['firstname'].' '.$user['lastname'],
                      'email' => $user['email'],
                      'tracking_code' => $user['tracking_code'],
                      'base64QRCode' => $base64QRCode,
                      'type' => $user['type']
                  ];

                  $pdf = PDF::loadView('emails.qrcode_pdf', compact('mailData'));

                 // Mail::send([], [], function ($message) use ($mailData, $pdf) {
                   //   $message->to($mailData['email'])
                    //      ->subject('NIES 2026 '.strtoupper($mailData['type']).' REGISTRATION')
                    //      ->attachData($pdf->output(), 'qrcode.pdf', [
                     //         'mime' => 'application/pdf',
                     //     ]);
                  // });
              } catch (\Exception $e) {
                  \Log::error('Error sending email: '.$e->getMessage());
                	
              }
          }

          // Delete temp profiles
          DB::table('temp_profiles')->where('tracking_code', $code)->delete();

          // Update the codes table
          $upcode = $code.'delz0';
          DB::table('codes')
              ->where('generated_code', $code)
              ->update(['generated_code' => $upcode]);

          return response()->json([
              'status' => true,
              'message' => 'Profiles finalized and emails sent successfully.',
          ]);
      }
  
  
  
  
  
  
  
  
  //contact us api
  
 public function send(Request $request)
  {
      $data = $request->validate([
          'name' => 'required',
          'email' => 'required|email',
          'phone' => 'required',
          'organisation' => 'required',
          'subject' => 'required',
          'message' => 'required',
      ]);

      try {

              Mail::raw("
      Name: {$data['name']}
      Email: {$data['email']}
      Phone: {$data['phone']}
      Organisation: {$data['organisation']}
      Subject: {$data['subject']}

      Message:
      {$data['message']}
              ", function($msg) use ($data) {
                  $msg->to([
                      'contactbrevity@nigeriaenergysummit.com',
                      'Inimfon.charles@brevityanderson.com',
                  ])->subject('New Contact Message: ' . $data['subject']);
              });

              return response()->json([
                  'status' => 'success',
                  'message' => 'Message sent successfully!'
              ]);

          } catch (\Throwable $e) {

              // Log to Laravel storage/logs/laravel.log
              \Log::error('Contact form send error', [
                  'error' => $e->getMessage(),
                  'file'  => $e->getFile(),
                  'line'  => $e->getLine(),
              ]);

              return response()->json([
                  'status' => 'error',
                  'message' => 'Failed to send message.',
                  'debug' => [
                      'error' => $e->getMessage(),
                      'line' => $e->getLine(),
                      'file' => $e->getFile(),
                  ]
              ], 500);
          }
  }

  
  
  
  
  
  
  
  
  
  
  
  public function getSponsorDetails(Request $request)
  {
      $code = $request->query('code');
      if(!$code) {
          return response()->json(['success' => false, 'message' => 'Tracking code is required'], 422);
      }

    
      $details = DB::table('temp_profiles')
        ->leftJoin('sponsors', 'temp_profiles.sponsor_id', '=', 'sponsors.id')
        ->leftJoin('sponsor_create_fronts', 'temp_profiles.sponsor_id', '=', 'sponsor_create_fronts.sponsor_id')
        ->select(
        'sponsor_create_fronts.*',
        'sponsors.*',
        'temp_profiles.*'
      )
        ->where('sponsor_create_fronts.generated_code', $code)
        ->first();

      $profiles = DB::table('temp_profiles')
          ->where('tracking_code', $code)
          ->get();

      $uploads = DB::table('images')
          ->whereIn('title', function($query) use ($code) {
              $query->select('title')
                    ->from('images')
                    ->where('title', 'like', "%$code%");
          })->get();

      return response()->json([
          'success' => true,
          'details' => $details,
          'profiles' => $profiles,
          'uploads' => $uploads
      ]);
  }

  
  
  public function codeAuth2Api(Request $request)
  {
      // 1. Validate
      $request->validate([
          'genCode' => 'required|string'
         
      ]);

     //'g-recaptcha-response' => 'required'
      $code = $request->genCode;

      // 2. Check if sponsor token exists
      $exists = DB::table('sponsor_create_fronts')
          ->where('generated_code', $code)
          ->count();

      if ($exists != 1) {
          return response()->json([
              'status' => false,
              'message' => 'Invalid token.'
          ], 400);
      }

      // 3. Check if temp profiles already exist
      $tempCount = DB::table('temp_profiles')
          ->where('tracking_code', $code)
          ->count();

      // ---------------------------------------
      // CASE 1: PROFILES ALREADY EXIST
      // ---------------------------------------
      if ($tempCount >= 1) {

          $profiles = DB::table('temp_profiles')
              ->where('tracking_code', $code)
              ->get();

          $details = DB::table('temp_profiles')
              ->leftJoin('sponsors', 'temp_profiles.sponsor_id', '=', 'sponsors.id')
              ->leftJoin('sponsor_create_fronts', 'temp_profiles.sponsor_id', '=', 'sponsor_create_fronts.sponsor_id')
              ->select(
                  'sponsor_create_fronts.*',
                  'sponsors.*',
                  'temp_profiles.*'
              )
              ->where('sponsor_create_fronts.generated_code', $code)
              ->first();

          $images = DB::table('images')
              ->where('title', 'like', "%{$code}%")
              ->get();

          return response()->json([
              'status' => true,
              'message' => 'Profiles found.',
              'code' => $code,
              'profiles' => $profiles,
              'details' => $details,
              'images' => $images
          ], 200);
      }

      // ---------------------------------------
      // CASE 2: NO PROFILES YET → GENERATE THEM
      // ---------------------------------------

      $frontData = DB::table('sponsor_create_fronts')
          ->where('generated_code', $code)
          ->first();

      if (!$frontData) {
          return response()->json([
              'status' => false,
              'message' => 'Sponsor details not found.'
          ], 404);
      }

      // Build an array of types and counts
      $types = [
          'vip'       => $frontData->vip,
          'exhibitor' => $frontData->exhibitor,
          'speaker'   => $frontData->speaker,
          'delegate'  => $frontData->delegate,
          'media'     => $frontData->media,
          'visitor'   => $frontData->visitor,
      ];

      foreach ($types as $type => $qty) {
          for ($i = 1; $i <= $qty; $i++) {
              DB::table('temp_profiles')->insert([
                  'type'         => $type,
                  'sponsor_id'   => $frontData->sponsor_id,
                  'project_id'   => 2,
                  'tracking_code'=> $code,
              ]);
          }
      }

      // Return the generated profiles
      $newProfiles = DB::table('temp_profiles')
          ->where('tracking_code', $code)
          ->get();

      $images = DB::table('images')
          ->where('title', 'like', "%{$code}%")
          ->get();

      return response()->json([
          'status' => true,
          'message' => 'Profiles generated successfully.',
          'code' => $code,
          'profiles' => $newProfiles,
          'images' => $images
      ], 201);
  }

  
  
  public function updateSponsor(Request $request)
        {
            $isFinalSubmit = $request->input('final_submit') == true;
            $code = $request->generated_code;
            $prefix = substr($code, 0, 3);

            // -------------------------------
            // 1. UPDATE ALL PROFILES
            // -------------------------------
            foreach ($request->firstname as $key => $value) {
                if (!empty($request->firstname[$key]) && !empty($request->lastname[$key])) {
                    $profileId = $request->user_id[$key];

                    Temp_profile::where('id', $profileId)->update([
                        'firstname'     => $request->firstname[$key],
                        'lastname'      => $request->lastname[$key],
                        'title'         => $request->title[$key],
                        'type'          => $request->type[$key],
                        'email'         => $request->email[$key],
                        'position'      => $request->position[$key],
                        'contactnumber' => $request->contactnumber[$key],
                        'twitter'       => $request->twitter[$key],
                        'facebook'      => $request->facebook[$key],
                        'linkedin'      => $request->linkedin[$key],
                        'organisation'  => $request->organisation,
                    ]);
                }
            }

            // -------------------------------
            // 2. FILE UPLOADS (SPONSOR)
            // -------------------------------
            if ($prefix === "SPA") {
                $uploadPath = public_path('assets/uploads/sponsor');
                $fileMap = [ 
                    'company_profile' => 'spr_comp_prof_', 
                    'sponsor_ad' => 'spr_adv_',
                    'sponsor_video' => 'spr_video_',
                    'evidence_payment' => 'spr_pay_', 
                    'agreement' => 'spr_agree_',
                    'ceo_bio' => 'ceo_bio_', 
                    'company_logo' => 'comp_logo_', 
                ];

                try {
                    foreach ($fileMap as $field => $namePrefix) {
                        if ($request->hasFile($field)) {
                            $file = $request->file($field);
                            $size = $file->getSize();
                            $filename = $namePrefix . $code . "." . $file->getClientOriginalExtension();
                            $file->move($uploadPath, $filename);

                            DB::table('images')->insert([
                                'title' => $filename,
                                'path'  => $namePrefix,
                                'size'  => number_format($size),
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    return response()->json([
                        "success" => false,
                        "message" => $e->getMessage()
                    ], 500);
                }
            }

            // -------------------------------
            // 3. FINAL SUBMISSION
            // -------------------------------
            if ($isFinalSubmit) {
                try {
                    $tempProfiles = DB::table('temp_profiles')
                        ->where('tracking_code', $code)
                        ->whereNotNull('firstname')
                        ->get();

                    if ($tempProfiles->isEmpty()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No profiles found for this tracking code.'
                        ], 404);
                    }

                    $inserts = [];
                    foreach ($tempProfiles as $profile) {
                        $inserts[] = [
                            'project_id' => $profile->project_id,
                            'firstname' => $profile->firstname,
                            'lastname' => $profile->lastname,
                            'email' => $profile->email,
                            'contactnumber' => $profile->contactnumber,
                            'type' => $profile->type,
                            'badge_count' => 0,
                            'approval' => 1,
                            'title' => $profile->title,
                            'position' => $profile->position,
                            'organisation' => $profile->organisation,
                            'tracking_code' => $profile->tracking_code,
                            'twitter' => $profile->twitter,
                            'facebook' => $profile->facebook,
                            'linkedin' => $profile->linkedin,
                            'bio' => $profile->bio,
                            'abstractq' => $profile->abstractq,
                        ];
                    }

                    DB::table('profiles')->insert($inserts);

                    // Send emails with QR codes
                    foreach ($tempProfiles as $profile) {
                        try {
                            $qrCode = QrCode::size(200)->generate($profile->tracking_code);
                            $base64QRCode = base64_encode($qrCode);

                            $userData = [
                                'name' => $profile->title.' '.$profile->firstname.' '.$profile->lastname,
                                'email' => $profile->email,
                                'tracking_code' => $profile->tracking_code,
                                'base64QRCode' => $base64QRCode,
                                'type' => $profile->type,
                            ];

                            $pdf = PDF::loadView('emails.qrcode_pdf', compact('userData'));

                            Mail::send([], [], function ($message) use ($userData, $pdf) {
                                $message->to($userData['email'])
                                        ->subject('NIES 2026 '.strtoupper($userData['type']).' REGISTRATION')
                                        ->attachData($pdf->output(), 'qrcode.pdf', ['mime' => 'application/pdf']);
                            });
                        } catch (\Exception $e) {
                            \Log::error('Error sending email: ' . $e->getMessage());
                        }
                    }

                    // Trash code & delete temp_profiles
                    $updateCode = $code.'sprdel0';
                    DB::table('sponsor_create_fronts')
                        ->where('generated_code', $code)
                        ->update(['generated_code' => $updateCode]);

                    DB::table('temp_profiles')->where('tracking_code', $code)->delete();

                    return response()->json([
                        'success' => true,
                        'message' => 'Sponsor registration submitted successfully.'
                    ], 200);

                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage()
                    ], 500);
                }
            }

            // -------------------------------
            // 4. If just saving updates
            // -------------------------------
            return response()->json([
                "success" => true,
                "message" => "Sponsor details updated successfully."
            ], 200);
        }



}

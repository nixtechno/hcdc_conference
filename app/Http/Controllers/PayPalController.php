<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\ExpressCheckout;
use Mail;
use App\Models\Transaxtn;
use App\Models\Invoice;
use App\Models\Profile;
use App\Models\Temp_profile;
use Session;
use DB;
use Redirect;
   
class PayPalController extends Controller
{
    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function payment(Request $request)
    {
        $data = [];
        $data['items'] = [
            [
                'name' => 'NIES 2023 REGISTRATION',
                'price' => $request->input('amount'),
                'booking_number'  => $request->input("tracking_code"),
                'qty' => 1,
                'profile_id'=>$request->input('profile_id')
            ]
        ];
 
        
        $data['invoice_id'] = $request->input('receipt_number');
        $data['invoice_description'] = $request->input('tracking_code');
        $data['return_url'] = route('payment.success');
        $data['cancel_url'] = route('payment.cancel');
        $data['total'] = $request->input('amount');
        $data['email'] = $request->input('email');
        $data['metadata'] = $request->input('metadata');
        
        // dd($data);
  
        $provider = new ExpressCheckout;
        
        
  
        $response = $provider->setExpressCheckout($data);
        
  
        $response = $provider->setExpressCheckout($data, true);
        
        // dd($response);
  
        return redirect($response['paypal_link']);
        
    }
    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function cancel()
    {
        dd('Your payment is canceled. You can create cancel page here.');
    }
    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function success(Request $request)
    {
        
        // dd($request);
        $provider = new ExpressCheckout;
        $response = $provider->getExpressCheckoutDetails($request->token);
        
        // dd($response);
  
        if (in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) {
            // dd('Your payment was successfully. You can create success page here.');
                // dd($response);
                
                // $details = ($paymentDetails['data']);
                
                // $meta_data = $details['metadata'];
                $paymentstatus = $response['ACK'];
                $references = $response['TOKEN'];
                $amount = $response['AMT'];
                $gatewayresponse = $response['PAYERSTATUS'];
                $payment_date = $response['TIMESTAMP'];
                $currency = $response['CURRENCYCODE'];
                $ip_address = $response['TOKEN'];
                // $paymentchannel = $response['PAYMENTREQUEST_0_CURRENCYCODE'];
                $paymentchannel = 'PAYPAL';
                $email = $response['EMAIL'];
                $authority =($response['PAYMENTREQUEST_0_SELLERPAYPALACCOUNTID']);
                $authorization_code = $response['PAYMENTREQUEST_0_SELLERPAYPALACCOUNTID'];
                $bank = $response['PAYMENTREQUEST_0_SELLERPAYPALACCOUNTID'];
                $country_code = $response['COUNTRYCODE'];
                $signature = $response['TOKEN'];
                $tracking_code =$response['DESC'];
                $profile_id =$response['INVNUM'];
        
                $trans = new Transaxtn;
                $trans->profile_id = $profile_id;
                $trans->tracking_code = $tracking_code;
                $trans->email = $email;
                $trans->amount = ($amount);
                $trans->references = $references;
                $trans->paymentstatus = $paymentstatus;
                $trans->gatewayresponse = $gatewayresponse;
                $trans->paymentchannel = $paymentchannel;
                $trans->currency = $currency;
                $trans->ip_address = $ip_address;
                $trans->authorization_code = $authorization_code;
                $trans->bank = $bank;
                $trans->country_code = $country_code;
                $trans->signature = $signature;
                $trans->payment_date = $payment_date;
                $trans->save();
                
                // $invc = new Invoice;
                // $invc->profile_id = $profile_id;
                // $invc->tracking_code = $tracking_code;
                // $invc->amount = ($amount);
                // $invc->currency = $currency;
                // $invc->status = 'paid';
                // $invc->description = 'Paystack Payment';
                // $invc->save();
                if (Session::has('sess_data')) {
                    $raw_session = session()->get('sess_data');
                    $date = date('Y-m-d h:i:s');
                    $title = $raw_session['title'];
                    $firstname = $raw_session['firstname'];
                    $lastname = $raw_session['lastname'];
                    $email = $raw_session['email'];
                    $type = $raw_session['type'];
                    $organisation = $raw_session['organisation'];
                    $contact_number = $raw_session['contactnumber'];
                    $location = $raw_session['location'];
                    $tracks = $raw_session['tracking_code'];
                    $block_id = $raw_session['block_id'];
                    $temp_id = $raw_session['temp_profile_id'];
                    
                    $block_name = 'Space '.$block_id;
                    
                    DB::table('occupant_data')->insert([
                      'block_id' => $block_id,
                      'block_name' => $block_name,
                      'company_name'=> $organisation,
                      'con_number' => $contact_number,
                      'con_email' => $email,
                      'contact_name' => $firstname,
                      'contact_lname' => $lastname,
                      'country' => $location,
                      'tracking_code'=> $tracks,
                      'temp_profile_id'=>$temp_id
                    ]);
                    
                    $users = DB::table('temp_profiles')->where('tracking_code', $tracks)->get();
                    $array = json_decode(json_encode($users), true);
                    $user = ($array[0]);
                    
                    // send email after booking on awaiting approval
                    Mail::send('emails.exhibition_book', $user, function($message) use ($user) {
                    $message->to($user['email']);
                    $message->subject('NIES 2023 EXHIBITION BOOKING');});
                    
                    //activate block to pending_book
                    $affected = DB::table('blocks')->where('block_no', $block_id)->update(['occupant' => $organisation,'status' => 'pending_book']);
                    
                    session()->forget('sess_data');
                    session()->flush();
                }
                $user = Temp_profile::find($profile_id)->toArray();
                
                Mail::send('emails.invite', $user, function($message) use ($user) {
                $message->to($user['email']);
                $message->subject('NIES 2023 REGISTRATION');});
                return redirect()->action('FrontController@congrats');
        }
  
        dd('Something is wrong.');
    }
}
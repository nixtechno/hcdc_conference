<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Omnipay\Omnipay;
use Session;
use App\Models\Transaxtn;
use App\Models\Invoice;
use App\Models\Profile;
use App\Models\Temp_profile;
use Mail;
use DB;

class OmnipayController extends Controller
{
    private $gateway;
    public function __construct()
    {
        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId(env('PAYPAL_CLIENT_ID'));
        $this->gateway->setSecret(env('PAYPAL_CLIENT_SECRET'));
        // $this->gateway->setTestMode('true');
    }
    public function pay(Request $request){
        $params = array(
              		'cancelUrl' 	=> url('error'),
              		'returnUrl' 	=> url('success'),
                	'profile_id' 	=> $request->profile_id, 
                	'tracking_code' 	=> $request->tracking_code, 
                	'description' 	=> $request->myresources, 
                	'amount' 	=> $request->amount,
                	'currency'=> env('PAYPAL_CURRENCY')
        	);
        	
        // 	dd($params);
        	
        	Session::put('params', $params);
        	Session::save();
        	
        try {
            $response = $this->gateway->purchase($params)->send();
            
            if($response->isRedirect()){
                
                
                $response->redirect();
                
            }else{
                
                return $response->getMessage();
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    public function success(Request $request)
    {
        
        
        
        if ($request->input('paymentId') && $request->input('PayerID') ){
            
            
            $params = Session::get('params');
            
            // dd($params['description']);
            
            

  		    
  		    $transaction = $this->gateway->completePurchase(array(
                'payer_id' => $request->input('PayerID'),
                'transactionReference' => $request->input('paymentId'),
                'description' => $params['description'],
                
                ));
                
                $response =$transaction->send();
                
                if($response->isSuccessful()){
                    $arr= $response->getData();
                    
                    $daq =json_decode($arr['transactions'][0]['description']);
                    $paymentstatus = $arr['payer']['status'];
                    $references = $arr['id'];
                    $amount = $arr['transactions'][0]['amount']['total'];
                    $gatewayresponse = $arr['state'];
                    $payment_date = $arr['create_time'];
                    $currency = $arr['transactions'][0]['amount']['currency'];
                    $ip_address = $arr['cart'];
                    $paymentchannel = 'PAYPAL';
                    $email = $arr['payer']['payer_info']['email'];
                    $authority =($arr['cart']);
                    $authorization_code = $arr['id'];
                    $bank = $arr['transactions'][0]['payee']['merchant_id'];
                    $country_code = $arr['payer']['payer_info']['country_code'];
                    $signature = $arr['id'];
                    $tracking_code = $daq->tracking_code;
                    $profile_id = $daq->profile_id;
                    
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
                else{
                    return $response->getMessage();
                }
        }
        else{
            return 'Payment is Declined!!';
        }
    }
    public function error(){
        return 'User declined the Payment!';
    }
}

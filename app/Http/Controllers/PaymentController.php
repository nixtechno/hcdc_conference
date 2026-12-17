<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Paystack;
use Mail;
use App\Models\Transaxtn;
use App\Models\Invoice;
use App\Models\Profile;
use App\Models\Catalog_payment;
use App\Models\Temp_profile;
use Session;
use DB;
use Redirect;

class PaymentController extends Controller
{

    /**
     * Redirect the User to Paystack Payment Page
     * @return Url
     */
    public function redirectToGateway(){
        
        // try {
        //     return Paystack::getAuthorizationUrl()->redirectNow();
        // } catch (\Exception $e) {
        //     return Redirect::back()->withMessage(['msg' => 'The paystack token has expired. Please refresh the page and try again.', 'type' => 'error']);
        // }
        return Paystack::getAuthorizationUrl()->redirectNow();
    }

    /**
     * Obtain Paystack payment information
     * @return void
     */
    public function handleGatewayCallback()
    {
        
        $paymentDetails = Paystack::getPaymentData();

        // dd($paymentDetails);
        // Now you have the payment details,
        // you can store the authorization_code in your db to allow for recurrent subscriptions
        // you can then redirect or do whatever you want
        $details = ($paymentDetails['data']);
        
        $meta_data = $details['metadata'];
        $paymentstatus = $details['status'];
        $references = $details['reference'];
        $amount = $details['amount'];
        $gatewayresponse = $details['gateway_response'];
        $payment_date = $details['paidAt'];
        $currency = $details['currency'];
        $ip_address = $details['ip_address'];
        $paymentchannel = $details['channel'];
        $cst = ($details['customer']);
        $email = $cst['email'];
        $authority =($details['authorization']);
        $authorization_code = $authority['authorization_code'];
        $bank = $authority['bank'];
        $country_code = $authority['country_code'];
        $signature = $authority['signature'];
        $tracking_code =$meta_data['tracking_code'];
        $type =$meta_data['type'];
        $profile_id =$meta_data['profile_id'];
        
        if($type == 'catalog'){
            
        $trans = new Catalog;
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
        
        
        $user = ['email' => $email];    
        
        Mail::send('emails.catalogue', $user, function($message) use ($user) {
        $message->to($user['email']);
        $message->subject('NIES Event catalogue Advert');});
        return redirect()->action('FrontController@congrats');
            
        }else{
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
            $message->subject('NIES 2026 EXHIBITION BOOKING');});
            
            //activate block to pending_book
            $affected = DB::table('blocks')->where('block_no', $block_id)->update(['occupant' => $organisation,'status' => 'pending_book']);
            
            session()->forget('sess_data');
            session()->flush();
        }
        
        
        
        
        $user = Temp_profile::find($profile_id)->toArray();
        
        
        // dd($user);
        
        Mail::send('emails.invite', $user, function($message) use ($user) {
        $message->to($user['email']);
        $message->subject('NIES 2026 REGISTRATION');});
        return redirect()->action('FrontController@congrats');
        }
    }

}

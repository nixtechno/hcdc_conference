<?php
   
namespace App\Http\Controllers;
   
use Illuminate\Http\Request;
use Session;
use Stripe;
use DB;
use Mail;
   
class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe()
    {
        dd('hello');
        return view('stripe');
    }
  
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
     
     public function webhook(Request $request)
    {
        //dd($request);
      
    }  
    
    
     public function stripePost(Request $request)
    { 
       // dd($request->all());
       
       
        
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $getdetails =   Stripe\Charge::create ([
            "source" => $request->input('stripeToken'),
            "amount" => $request->input('amount'),
            "currency" => 'usd',
            "statement_descriptor" => $request->input('tracking_code'),
            "receipt_email" => $request->input('receipt_email'),
            "description" => "NIPS Payment from Brevity Aderson." 
        ]);
        
        
    if($getdetails->status ==="succeeded"){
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
            $track = $raw_session['tracking_code'];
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
              'tracking_code'=> $track,
              'temp_profile_id'=>$temp_id
            ]);
            
            $users = DB::table('temp_profiles')->where('tracking_code', $track)->get();
            $array = json_decode(json_encode($users), true);
            $user = ($array[0]);
            
            // send email after booking on awaiting approval
            Mail::send('emails.exhibition_book', $user, function($message) use ($user) {
            $message->to($user['email']);
            $message->subject('NIES 2022 EXHIBITION BOOKING');});
            
            //activate block to pending_book
            $affected = DB::table('blocks')->where('block_no', $block_id)->update(['occupant' => $organisation,'status' => 'pending_book']);
            
            session()->forget('sess_data');
        }
        
        
    DB::table('stripe_transaxtns')->insert([
        'amount' => $getdetails->amount,
        'profile_id' => $request->input('receipt_number'),
        'currency' => $getdetails->currency,
        'reference_id' => $getdetails->id,
        'payment_method' => 'stripe',
        'project_id' => 2,
        'tracking_code' => $request->input('order_id'),
        'email' => $getdetails->receipt_email,
        'paid' => $getdetails->status,
    ]);


    DB::table('transaxtns')->insert([
        'amount' => $getdetails->amount,
        'profile_id' => $request->input('receipt_number'),
        'currency' => $getdetails->currency,
        'references' => $getdetails->id,
        'payment_method' => 'Stripe',
         'bank' => 'Stripe',
          'project_id' => 2,
        'tracking_code' => $request->input('order_id'),
        'email' => $getdetails->receipt_email,
        'paymentstatus' => $getdetails->status,
    ]);

if($getdetails->status !== "succeeded"){
    session()->flash('error', 'There was a failure on this transaction, please try again later');
    return redirect()->back();
}

Session::flash('success', 'Payment successful!');
return view('frontend.stripe_success');
}


return view('frontend.stripe_unsuccessful');
        // $log = $logg->toArray();
        // dd($log);

    }
    
    public function prestripePost(Request $request){ 
        $email = $request->input('email');
        $amount = $request->input('amount');
        $profileid = $request->input('receipt_number');
        $tracking_code = $request->input('tracking_code');
        $matadat = $request->input('metadata');
         return view('stripe')
         ->with(compact('email'))
         ->with(compact('amount'))
         ->with(compact('profileid'))
         ->with(compact('tracking_code'))
         ->with(compact('matadat'))
         ;
    }
}
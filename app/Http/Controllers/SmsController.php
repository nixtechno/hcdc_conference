<?php

namespace App\Http\Controllers;

use App\Models\Sms;
use App\Models\Profile;
use DB;
use Mail;
use Auth;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        $this->middleware('permission:sms', ['only' => ['index', 'show']]);
    }
    public function index()
    {
        if (Auth::check()) {
        $categories =   Profile::get();
        // dd($data);
        return view('communicate.sms', compact('categories'));
        }else{
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function email()
    {
        if (Auth::check()) {
        $categories =   Profile::get();
        return view('communicate.email', compact('categories'));
        }else{
            return redirect()->action('HomeController@index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function email_create(Request $request)
    {
        if ($request->has('sms_group')) {
           
           
            $rec = $request->input('group');
            $header = $request->input('header');
            $body = $request->input('body');
            
            
            foreach ($rec as  $value) {
                $data = DB::table('profiles')
                ->select('profiles.id')
                ->where('profiles.type', '=', $value)
                ->get();
                
                $plucked = $data->pluck('id');
                $user = Profile::find($plucked)->toArray();
                
                foreach($user as $useme){
                $useme['header']=$header;
                $useme['body']=$body;
                Mail::send('emails.structure', $useme, function($message) use ($useme) {
                $message->to($useme['email']);
                $message->subject($useme['header']);});
                }
                
            }
                return redirect()->back()
                ->with('type', 'success')
                ->with('message', 'Message was Sent Successfully!');
        }
    }

    public function getCategory($category_id)
    {
        $data = Profile::where('id', $category_id)->get();
        \Log::info($data);
        return response()->json(['data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        function sendsms_post ($url, array $params) {
                $params = http_build_query($params);
                $ch = curl_init(); 
                curl_setopt($ch, CURLOPT_URL,$url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
                curl_setopt($ch, CURLOPT_ENCODING,'');
                curl_setopt($ch, CURLOPT_MAXREDIRS,10);
                curl_setopt($ch, CURLOPT_TIMEOUT,0);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION,true);
                curl_setopt($ch, CURLOPT_HTTP_VERSION,CURL_HTTP_VERSION_1_1);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST,'POST');
                curl_setopt($ch, CURLOPT_POSTFIELDS, $params);   
                $output=curl_exec($ch);
                curl_close($ch);
                return $output;        
            }
            
        if ($request->has('sms_group')) {
           
            $rec = $request->input('group');
            
            foreach ($rec as  $value) {
                
                $data = DB::table('profiles')
                ->select('profiles.contactnumber')
                ->where('profiles.type', '=', $value)
                ->get();
                $plucked = $data->pluck('contactnumber');
                $message =  $request->input('message');
                $sender =  $request->input('sender');
                $recipients = implode(",",$plucked->toArray());
                $url = 'https://app.smartsmssolutions.com/io/api/client/v1/sms/';
                $sms_array = array (
                    'token' => 'c5ir8HwLOnYeORsovD1LY2DPJq4DbOEpBPAoa7wVvC1glQ8ZiMwVzhpyBOMd4FloHpCtpFa8Ss3CjmEpsEnCLebQKYWBTNz5SDfC',
                    'sender' => $sender,
                    'to' => $recipients,
                    'message' => $message,
                    'type' => 0,
                    'routing' => 3,
                    'ref_id' => '',
                    'simserver_token' => '',
                    'dlr_timeout' => '',
                    'schedule' => ''
                );
                $post_sms = sendsms_post($url, $sms_array);
                $post_sms2 = explode(" ", $post_sms);
                
                // dd($post_sms2);
            }
            if (in_array("Completed", $post_sms2)){
                    return redirect()->back()
                    ->with('type', 'success')
                    ->with('message', 'Message was Sent Successfully!');
            }else{
                return redirect()->back()
                ->with('type', 'danger')
                ->with('message', 'Message Was Not Sent!');
            }
        }
        elseif($request->has('sms_single')){
        
            $message =  $request->input('message');
            $recipients = $request->input('profile');
            $sender =  $request->input('sender');
            $url = 'https://app.smartsmssolutions.com/io/api/client/v1/sms/';
            $sms_array = array (
                'token' => 'c5ir8HwLOnYeORsovD1LY2DPJq4DbOEpBPAoa7wVvC1glQ8ZiMwVzhpyBOMd4FloHpCtpFa8Ss3CjmEpsEnCLebQKYWBTNz5SDfC',
                'sender' => $sender,
                'to' => $recipients,
                'message' => $message,
                'type' => 0,
                'routing' => 3,
                'ref_id' => '',
                'simserver_token' => '',
                'dlr_timeout' => '',
                'schedule' => ''
            );
            $post_sms = sendsms_post($url, $sms_array);
            // if (in_array("Completed", $post_sms)){
            //         return redirect()->back()
            //         ->with('type', 'success')
            //         ->with('message', 'Message was Sent Successfully!');
            // }else{
            //     return redirect()->back()
            //     ->with('type', 'danger')
            //     ->with('message', 'Message Was Not Sent!');
            // }
             return redirect()->back()
                    ->with('type', 'success')
                    ->with('message', 'Message was Sent Successfully!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Sms  $sms
     * @return \Illuminate\Http\Response
     */
    public function show(Sms $sms)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Sms  $sms
     * @return \Illuminate\Http\Response
     */
    public function edit(Sms $sms)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Sms  $sms
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sms $sms)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sms  $sms
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sms $sms)
    {
        //
    }
}

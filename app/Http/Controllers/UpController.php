<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use DB;
// use Auth;
use DataTables;
use App\Models\Activitylog;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = Profile::latest()->get();
            // $data = Profile::select(['profile_id', 'firstname','lastname', 'organisation', 'email', 'created_at', 'updated_at']);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $btn = '<i class="glyphicon glyphicon-print c-default"></i>&nbsp;&nbsp;<i class="glyphicon glyphicon-comment c-default"></i>&nbsp;&nbsp;<i class="glyphicon glyphicon-qrcode c-default"><br></i>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
                dd($data);
        }
        return view('profiles.index');
    }    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $profiles = Profile::latest()->paginate(8);
        return view('profiles.create', compact('profiles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $profile = new Profile();
        $profile->title = $request->input('title');
        $profile->firstname = $request->input('firstname');
        $profile->lastname = $request->input('lastname');
        $profile->email = $request->input('email');
        $profile->type = $request->input('type');
        $profile->organisation = $request->input('organisation');
        $profile->position = $request->input('position');
        $profile->contactnumber = $request->input('contactnumber');
        // $profile->project_id = $request->input('project_id');
        $profile->project_id = 1;
        // if ($request->file('passport')) {

        //     $image = $request->file('passport');
        //     $filename = date('Y-m-d-H') . '-' . $image->getClientOriginalName();
        //     $path = 'uploads/projects/' . $filename;
        //     Image::make($image->getRealPath())->resize(200, 200)->save($path);
        //     $profile->passport = $path;
        // }
        $profile->save();

        $fullname = $request->input('firstname').' '.$request->input('lastname');
        $action = new Activitylog();
        $action->activity = 'Added  Profile'.' : '.$fullname;
        $action->user_id = Auth::user()->id;
        $action->save();

        // $msg =  $request->input('message');
        // die();
        $username = 'naviyd';
        $password = 'uwaremegho';
        // $message =  $request->input('body');
        // dd($message);
        $message =  'Registration Successful, Thank you';
        $sender =  'BishopCol';
        $recipients = $request->input('contactnumber');
        // $recipients =  $request->input('contactnumber');
        // $profile->position = $request->input('position');

        $url = 'http://api.smartsmssolutions.com/smsapi.php?username=naviyd&password=uwaremegho&sender='. rawurlencode($sender) . '&recipient=' . rawurlencode($recipients) . '&message=' . rawurlencode($message) . '';
        // $url = 'http://emperorsms.com/emperorapi.php?username=digital&password=save&sender='
        //  . rawurlencode($sender) . '&recipient=' . rawurlencode($recipients) . '&message=' . rawurlencode($message) . '';

        function sendsms_post($url, array $params)
        {
            $params = http_build_query($params);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
            $output = curl_exec($ch);
            curl_close($ch);
            return $output;
        }
        $sms_array = array(
            'username' => $username,
            'password' => $password,
            'message'   => $message,
            'sender'    => $sender,
            'recipient' => $recipients
        );
        $post_sms = sendsms_post($url, $sms_array);
        $profile->save();
        return redirect()->action('ProfileController@index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function show(Profile $profile)
    {
        
        die('check');
        return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function edit(Profile $profile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Profile $profile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function destroy(Profile $profile)
    {
        //
    }
}

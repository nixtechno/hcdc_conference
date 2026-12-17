<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Code;
use App\Models\Sponsor_create_front;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Auth;
use Mail;
use DB;
use PDF;
use App\Models\Profile;
use App\Models\Sponsor;
use App\Models\Temp_profile;
use Illuminate\Support\Arr;
use Session;
use App\Models\SiteAuthController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        $this->middleware('permission:sponsorcode-list', ['only' => ['index']]);
        $this->middleware('permission:sponsorcode-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:generalcode-create', ['only' => ['others']]);
        $this->middleware('permission:sponsorcode-update', ['only' => ['updateSpns']]);
    }
     public function index()
    {
        if (Auth::check()) {
            
            
            $data = DB::table('sponsor_create_fronts')
            ->select('sponsor_create_fronts.*','sponsors.company_name','sponsors.category','users.name')
            ->join('sponsors','sponsors.id','=','sponsor_create_fronts.sponsor_id')
            ->join('users','users.id','=','sponsor_create_fronts.create_user_id')
            ->latest()->get();
          
            return view('codes.index',compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    
    
    
    public function others()
    {
        $codes = Code::latest()->get();
        $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
            
        return view('codes.others', compact('codes', 'vips', 'sponsors'));
    }
    
    public function others2(Request $request)
    {
        if (Auth::check()) {
            $codes = Code::latest()->get();
            $sponsors = Sponsor::latest()->get();
        
            if ($request->ajax()) {

                $data = DB::table('codes')
            // ->select('codes.*', 'users.name')
            // ->join('users', 'users.id', '=', 'codes.create_user_id')
            ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('generated_code'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['generated_code'], $request->get('generated_code')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['generated_code']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['name']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                
                                return false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }

        return view('codes.others2',compact('codes', 'sponsors'));
        // return view('codes.others2',compact('codes', 'sponsors'));
        }
        else{
            return redirect()->action('HomeController@index');
        }
    }
    
    
    public function updateSpns(Request $request)
    {
         
        
        $getdetails = DB::table('sponsor_create_fronts')->where('id', $request->input('id'))->get();
        
        
        
        foreach($getdetails as $getd)
        {
            $sum[] = [
                'vip' => $request->input('extravip') + $getd->vip,
                'exhibitor' => $request->input('extraexhibitor') + $getd->exhibitor,
                'speaker' => $request->input('extraspeaker') + $getd->speaker,
                'delegate' => $request->input('extradelegate') + $getd->delegate,
                'media' => $request->input('extramedia') + $getd->media,
                'visitor' => $request->input('extravisitor') + $getd->visitor,
                'company_logo' => $request->input('company_logo'),
                'company_profile' => $request->input('company_profile'),
                'ceo_bio' => $request->input('ceo_bio'),
                'advert_design' => $request->input('advert_design'),
                'agreement' => $request->input('agreement'),
        ];
        $updates = DB::table('sponsor_create_fronts')->where('id',$request->input('id'))->update($sum[0]);
        }
        $updatecheck = DB::table('temp_profiles')->where('tracking_code', $getdetails[0]->generated_code)->count();
        
        
        if($updatecheck == 0)
        {
           return redirect()->back(); 
        }
        
        if($updatecheck >= 1)
        {
            
            
        $summy = $request->all(); 
      $x = 1;   
   
         foreach ($summy as $item) {
             
           
            
  while($x <= $summy['extravip']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'vip',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
  'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
}
}
 $x = 1;
foreach ($summy as $item) {
  while($x <= $summy['extraexhibitor']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'exhibitor',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
  'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
}
}
 $x = 1;
foreach ($summy as $item) {
  while($x <= $summy['extraspeaker']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'speaker',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
  'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
}
}

 $x = 1;
foreach ($summy as $item) {
  while($x <= $summy['extradelegate']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'delegate',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
  'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
}
}
 $x = 1;
foreach ($summy as $item) {
  while($x <= $summy['extramedia']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'media',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
  'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
}
}
 $x = 1;
foreach ($summy as $item) {
  while($x <= $summy['extravisitor']){
      $insert= DB::table('temp_profiles')->insert([
  'type' => 'visitor',
 'sponsor_id' => $getdetails[0]->sponsor_id, 
 'project_id' => 2,
'tracking_code' =>  $getdetails[0]->generated_code,
 ]);
 $x++;
            
}
}
        }
  return redirect()->back(); 
      
        

     
        // $postData = $request->except('_method', '_token', 'submit');
        // $dby = $request->input('id');
        
        // $code = DB::table('sponsor_create_fronts')->where('id',$dby);
        // $code->update($postData);
        // return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $codes = Code::latest()->get();
        $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
        return view('codes.create', compact('codes', 'vips', 'sponsors'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        function randomPassword()
        {
            $rew = date("Ymd");
            $qwa = date("hisa");
            $alphabet = 'abcdefghijkl' . $qwa . 'mnopqrstuvwxyzABCDEFGHIJK' . $rew . 'LMNOPQRSTUVWXYZ1234567890';
            $pass = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 23; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass); //turn the array into a string
        }

        $code = new Code();
        // dd($request->all());
        if($request->input('type')=='VIP'){
            $code->generated_code = substr($request->input('type'), 0, 3) . randomPassword() . $request->input('qty');
            $code->vip = $request->input('qty');
        }elseif($request->input('type')=='SPEAKER'){
            $code->generated_code = 'SPK'. randomPassword() . $request->input('qty');
            $code->speaker = $request->input('qty');
        }elseif($request->input('type')=='DELEGATE'){
            $code->generated_code = substr($request->input('type'), 0, 3) . randomPassword() . $request->input('qty');
            $code->delegate = $request->input('qty');
        }elseif($request->input('type')=='DIPLOMAT'){
            $code->generated_code = substr($request->input('type'), 0, 3) . randomPassword() . $request->input('qty');
            $code->diplomat = $request->input('qty');
        }elseif($request->input('type')=='EXHIBITOR'){
            $code->generated_code = substr($request->input('type'), 0, 3) . randomPassword() . $request->input('qty');
            $code->exhibitor = $request->input('qty');
        }elseif($request->input('type')=='MEDIA'){
            $code->generated_code = substr($request->input('type'), 0, 3) . randomPassword() . $request->input('qty');
            $code->media = $request->input('qty');
        }elseif($request->input('type')=='NIGERIAN GAS ASSOCIATION'){
            $code->generated_code = 'NGA' . randomPassword() . $request->input('qty');
            $code->media = $request->input('qty');
        }elseif($request->input('type')=='GUEST'){
            $code->generated_code = 'GST' . randomPassword() . $request->input('qty');
            $code->guest = $request->input('qty');
        }else{
            $code->generated_code = substr('VISITOR', 0, 3) . randomPassword() . $request->input('qty');
            $code->visitor = $request->input('qty');
        }
        $code->qty =$request->input('qty');
        $code->type =$request->input('type');
        $code->status = $request->input('status');
        $code->create_user_id = Auth::user()->id;
        // dd($code->all());
        $code->save();
        return back();
    }
    
    public function privilege(Request $request)
    {

        function randomPassword2()
        {
            $rew = date("Ymd");
            $qwa = date("hisa");
            $alphabet = 'abcdefghijkl' . $qwa . 'mnopqrstu' . $qwa . 'vwxyzABCDEFGHIJK' . $rew . 'LMNOPQRSTU' . $qwa . 'VWXYZ1234567890';
            $pass = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 16; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass); //turn the array into a string
        }

        $code = new Sponsor_create_front();
        $code->sponsor_id = $request->input('sponsor_id');
        $code->generated_code = 'SPA' . randomPassword2();
        $code->agreement = $request->input('agreement');
        $code->vip = $request->input('vip');
        $code->exhibitor = $request->input('exhibitor');
        $code->speaker = $request->input('speaker');
        $code->delegate = $request->input('delegate');
        $code->media = $request->input('media');
        $code->visitor = $request->input('visitor');
        $code->company_logo = $request->input('company_logo');
        $code->company_profile = $request->input('company_profile');
        $code->ceo_bio = $request->input('ceo_bio');
        $code->advert_design = $request->input('advert_design');
        $code->currency = $request->input('currency');
        $code->evidence_payment = $request->input('evidence_payment');
        $code->video_update = $request->input('video_update');
        $code->create_user_id = Auth::user()->id;
        $code->save();
        return back();
        // dd();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function codeCheck()
    {    
        // dd('Hello');
        return view('codes.check');
    }
    public function codeCheck2()
    {    
        return view('codes.check2');
    }

    public function codeAuth(Request $request)
    {
        $this->validate($request,[
        'g-recaptcha-response' => 'required'
        ]);

       $code = $request->input('genCode');
       $nga_code = substr($code,0,3);
    
    
    if($nga_code === "NGA")
    {
      return  redirect()->action('FrontController@forefront');
       //return back()->with('success', 'NGA Codes are not validated here please go to https://reg.nigieraenergysummit.com, click on Nigeria Gas Association Tab then paste this code in the entry Box' ); 
    }
    $isthere = DB::table('codes')->where('generated_code', $code)->count();
    if($isthere == 1){ 
         $datt = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->count();
        if($datt >= 1){ 
            $datts = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->get()->toArray();
            
            
            // dd($datts);
            return view('codes.check')
           ->with(compact('datts'))
           ->with(compact('isthere'));
            
        }
    
        if( $datt == 0)
        {
            
            $check =    DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->pluck('tracking_code');
            $grabqty1 = DB::table('codes')->where('generated_code', $request->input('genCode'))->get();

            foreach($grabqty1 as $grabqty)
            {
                          $summy[] =[ 'vip' => $grabqty->vip,
                                      'exhibitor' => $grabqty->exhibitor,
                                      'speaker' => $grabqty->speaker,
                                      'delegate' => $grabqty->delegate, 
                                      'media' => $grabqty->media,
                                      'visitor' => $grabqty->visitor,
                                      'guest' => $grabqty->guest,
                                      'diplomat' => $grabqty->diplomat
                                    ];
            }
                 $x = 1;
                foreach ($summy as $item) {
                      while($x <= $item['vip']){
                          $insert= DB::table('temp_profiles')->insert([
                      'type' => 'vip',
                      'project_id' => 2,
                      'tracking_code' =>  $request->input('genCode'),
                     ]);
                     $x++;
                    }
                }
                 $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['exhibitor']){
                      $insert= DB::table('temp_profiles')->insert([
                      'type' => 'exhibitor',
                      'project_id' => 2,
                      'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                 $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['speaker']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'speaker',
                  'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                 $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['delegate']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'delegate',
                  'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['diplomat']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'diplomat',
                  'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['guest']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'guest',
                  'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                 $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['media']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'media',
                //  'sponsor_id' => $item['sponsor_id'], 
                  'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                 $x = 1;
                foreach ($summy as $item) {
                  while($x <= $item['visitor']){
                      $insert= DB::table('temp_profiles')->insert([
                  'type' => 'visitor',
                // 'sponsor_id' => $item['sponsor_id'], 
                 'project_id' => 2,
                'tracking_code' =>  $request->input('genCode'),
                 ]);
                 $x++;
                }
                }
                
                $datts = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->get();
                return view('codes.check')
                 ->with(compact('datts')); 
            
        }
        
    }
    else{
        return back()->with('success', 'Invalid Token');
    }

        
        
    }
    
    public function ngaCodeAuth(Request $request){
        $code = $request->code;
        $isthere = DB::table('codes')->where('generated_code', $code)->count();
        
        if($isthere > 0){
            $check = DB::table('prices')->select('item','amount','status')->get();
            $nga = $check->where('item','=','NGA')->first()->amount;
            
            if(isset($check->where('item','=','FPBM')->first()->amount)){
                $fpbm = $check->where('item','=','FPBM')->first()->amount;
            }else{
                $fpbm = 0;
            }
            $data_check = DB::table('codes')->where('generated_code', $code)->where('VIP',1)->get();
            if($data_check->isEmpty()){
                return view('frontend.nga_register')->with('code',$code)->with('fpbm',$fpbm)->with('nga',$nga);
            }else{
                return redirect()->back();
            }
        }else{
            
            return redirect()->back()->with('nga', "Invalid NGA code entered");
        }
    }

    public function codeIn(Request $request)
    {

        if($request->input('save_final') !== null)
        {
            foreach($request->input('firstname') as $key => $value) {

            if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
            {
        	        $profile = new Profile();
                    $profile->firstname = $request->input('firstname')[$key];
                    $profile->lastname = $request->input('lastname')[$key];
                    $profile->email = $request->input('email')[$key];
                    $profile->title = $request->input('title')[$key];
                    $profile->location = $request->input('location')[$key];
                    $profile->contactnumber = $request->input('contactnumber')[$key];
                    $profile->position = $request->input('position')[$key];
                    $profile->organisation = $request->input('organisation')[$key];
                    $profile->type = 'VIP';
                    $profile->badge_count  =  0;
                    $profile->twitter = $request->input('twitter')[$key];
                    $profile->facebook = $request->input('facebook')[$key];
                    $profile->linkedin = $request->input('linkedin')[$key];
                    $profile->bio = $request->input('bio')[$key];
                    $profile->abstractq = $request->input('abstractq')[$key];
                    $profile->approval = 1;
                    $profile->save();
                    $user = Profile::find($profile->id)->toArray();
                    
                    
                    try {
                       Mail::send('emails.invite', $user, function($message) use ($user) {
                        $message->to($user['email']);
                        $message->subject('NIES 2025 REGISTRATION');});
                        
            
                        $lastin =  DB::table('codes_to_profiles')->insert(
                            ['profile_id' =>  $profile->id, 'code_id' => $code_id]
                        );
                        
                        // Email sent successfully
                        // You can log success or perform other actions here if needed
                    
                    } catch (\Exception $e) {
                        // An error occurred while sending the email
                        // Log the error or perform appropriate error handling
                        \Log::error('Error sending email: ' . $e->getMessage());
                        
                        // Optionally, you can notify the user about the error
                        // For example, if this is part of a web request, you can return a response
                        
                        
                        
                        // return response()->json(['error' => 'An error occurred while sending the email. Please try again later.'], 500);
                    }
                    
                    
                }

        
}
        }
        else{
            
             if($request->input('save') !== 'null')
        {
           $tokeen = $request->input('access_token');
           
           $checkentry = DB::table('temp_profiles')->where('tracking_code', $tokeen)->get();

           if(empty($checkentry)){
               
               foreach($request->input('firstname') as $key => $value) {

    if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
    {
        
         $profile = new Temp_profile();
            $profile->firstname = $request->input('firstname')[$key];
            $profile->lastname = $request->input('lastname')[$key];
            $profile->email = $request->input('email')[$key];
            $profile->title = $request->input('title')[$key];
            $profile->location = $request->input('location')[$key];
            $profile->contactnumber = $request->input('contactnumber')[$key];
            $profile->position = $request->input('position')[$key];
            $profile->organisation = $request->input('organisation')[$key];
            $profile->type = $request->input('access_token');
            $profile->twitter = $request->input('twitter')[$key];
            $profile->facebook = $request->input('facebook')[$key];
            $profile->linkedin = $request->input('linkedin')[$key];
            $profile->bio = $request->input('bio')[$key];
            $profile->abstractq = $request->input('abstractq')[$key];
            $profile->status = 'In Progress';
            $profile->tracking_code = $request->input('access_token');
            $profile->sponsor_id = $request->input('sponsor_id');
            $profile->save();
             
           }
        }
           }

foreach($request->input('firstname') as $key => $value) {

    if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
    {
	         $insert[] = [ 
            'firstname' => $request->input('firstname')[$key],
            'lastname' => $request->input('lastname')[$key],
            'email' => $request->input('email')[$key],
            'title' => $request->input('title')[$key],
            'location' => $request->input('location')[$key],
            'contactnumber' => $request->input('contactnumber')[$key],
            'position' => $request->input('position')[$key],
            'organisation' => $request->input('organisation')[$key],
            'type' => $request->input('type')[$key],
            'status' => 'Reg Progress',
            'sponsor_id'  =>  $request->input('sponsor_id'),
            'tracking_code' => $request->input('access_token'),
            'twitter' => $request->input('twitter')[$key],
            'facebook' => $request->input('facebook')[$key],
            'linkedin' => $request->input('linkedin')[$key],
            'bio' => $request->input('bio')[$key],
            'abstractq' => $request->input('abstractq')[$key],
                   ];
        }
        }
        $checkentry2 = $checkentry;
        
        foreach($checkentry2 as $key => $checkentry)
        {
            
            $insert2[] = [ 
                'firstname' => $checkentry->firstname,
                'lastname' => $checkentry->lastname,
                'email' => $checkentry->email,
                'title' => $checkentry->title,
                'location' => $checkentry->location,
                'contactnumber' => $checkentry->contactnumber,
                'position' => $checkentry->position,
                'organisation' => $checkentry->organisation,
                'type' => $checkentry->type,
                'status' => 'Reg Progress',
                'sponsor_id'  =>  $checkentry->sponsor_id,
                'tracking_code' => $checkentry->tracking_code,
                'twitter' => $checkentry->twitter,
                'facebook' => $checkentry->facebook,
                'linkedin' => $checkentry->linkedin,
                'bio' => $checkentry->bio,
                'abstractq' => $checkentry->abstractq,
                       ];
            }
        

        }
    }
    }
    public function temp_profile(Request $request)
    {
      $code_id = $request->input('code_id');

      foreach($request->input('firstname') as $key => $value) {

         if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
           {
	        $profile = new Temp_profile();
            $profile->firstname = $request->input('firstname')[$key];
            $profile->lastname = $request->input('lastname')[$key];
            $profile->email = $request->input('email')[$key];
            $profile->title = $request->input('title')[$key];
            $profile->location = $request->input('location')[$key];
            $profile->contactnumber = $request->input('contactnumber')[$key];
            $profile->position = $request->input('position')[$key];
            $profile->organisation = $request->input('organisation')[$key];
            $profile->type = 'VIP';
            $profile->status = 'In Progress';
            $profile->badge_count  =  0;
            $profile->twitter = $request->input('twitter')[$key];
            $profile->facebook = $request->input('facebook')[$key];
            $profile->linkedin = $request->input('linkedin')[$key];
            $profile->bio = $request->input('bio')[$key];
            $profile->abstractq = $request->input('abstractq')[$key];
            $profile->save();
            
        }

        
}

        
   
    }
    
    public function codeAuth2(Request $request)
    { $this->validate($request,[
        'g-recaptcha-response' => 'required'
        ]);
       $code = $request->input('genCode');
       $isthere = DB::table('sponsor_create_fronts')->where('generated_code', $code)->count();
      
        if($isthere == 1)
        { 
            $datt = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->count();
            if($datt >= 1){ 
                $datts = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->get()->toArray();
                $isthere = DB::table('temp_profiles')
                ->leftJoin('sponsors', 'temp_profiles.sponsor_id', '=', 'sponsors.id')
                ->leftJoin('sponsor_create_fronts', 'temp_profiles.sponsor_id', '=', 'sponsor_create_fronts.sponsor_id')
                ->select('sponsor_create_fronts.*', 'sponsors.*', 'temp_profiles.*')
                ->where('sponsor_create_fronts.generated_code', $code)->first();
                $images = DB::table('images')
                ->where('title', 'like', '%'.$code.'%')->get();
          
          
         
            return view('frontend.company')
           ->with(compact('datts'))
           ->with(compact('images'))
           ->with(compact('isthere'))
           ->with('codes', $code); 
           
            }
            if( $datt == 0){
                $check =    DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->pluck('tracking_code');
                $grabqty1 = DB::table('sponsor_create_fronts')->where('generated_code', $request->input('genCode'))->get();
    
                                    foreach($grabqty1 as $grabqty)
                                    {$summy[] =['vip' => $grabqty->vip,
                                                      'exhibitor' => $grabqty->exhibitor,
                                                     'speaker' => $grabqty->speaker,
                                                     'delegate' => $grabqty->delegate, 
                                                    'media' => $grabqty->media,
                                                    'visitor' => $grabqty->visitor,
                                                    'sponsor_id' => $grabqty->sponsor_id,
                                        ];}
                                     $x = 1;
                                        foreach ($summy as $item) {
                                          while($x <= $item['vip']){$insert= DB::table('temp_profiles')->insert([
                                          'type' => 'vip',
                                         'sponsor_id' => $item['sponsor_id'], 
                                          'project_id' => 2,
                                        'tracking_code' =>  $request->input('genCode'),
                                         ]);
                                         $x++;}
                                        }
                                     $x = 1;
                                        foreach ($summy as $item) {
                                          while($x <= $item['exhibitor']){
                                              $insert= DB::table('temp_profiles')->insert([
                                          'type' => 'exhibitor',
                                         'sponsor_id' => $item['sponsor_id'], 
                                          'project_id' => 2,
                                        'tracking_code' =>  $request->input('genCode'),
                                         ]);
                                         $x++;}
                                        }
                                     $x = 1;
                                        foreach ($summy as $item) {
                                          while($x <= $item['speaker']){
                                              $insert= DB::table('temp_profiles')->insert([
                                          'type' => 'speaker',
                                         'sponsor_id' => $item['sponsor_id'], 
                                          'project_id' => 2,
                                        'tracking_code' =>  $request->input('genCode'),
                                         ]);
                                         $x++;}
                                        }
                                     $x = 1;
                                        foreach ($summy as $item) {
                                          while($x <= $item['delegate']){
                                              $insert= DB::table('temp_profiles')->insert([
                                          'type' => 'delegate',
                                         'sponsor_id' => $item['sponsor_id'], 
                                          'project_id' => 2,
                                        'tracking_code' =>  $request->input('genCode'),
                                         ]);
                                         $x++;}
                                        }
                                     $x = 1;
                                        foreach ($summy as $item) {
                                          while($x <= $item['media']){
                                              $insert= DB::table('temp_profiles')->insert([
                                          'type' => 'media',
                                         'sponsor_id' => $item['sponsor_id'], 
                                          'project_id' => 2,
                                        'tracking_code' =>  $request->input('genCode'),
                                         ]);
                                         $x++;}
                                        }
                                     $x = 1;
                                        foreach ($summy as $item) {
                                      while($x <= $item['visitor']){
                                          $insert= DB::table('temp_profiles')->insert([
                                      'type' => 'visitor',
                                     'sponsor_id' => $item['sponsor_id'], 
                                     'project_id' => 2,
                                    'tracking_code' =>  $request->input('genCode'),
                                     ]);
                                     $x++;}
                                    }
                // $isthere = DB::table('temp_profiles')->leftJoin('sponsors', 'temp_profiles.sponsor_id', '=', 'sponsors.id')
                // ->leftJoin('sponsor_create_fronts', 'temp_profiles.sponsor_id', '=', 'sponsor_create_fronts.sponsor_id')->first();
                
                dd('We are Sorry, please refresh Page...');
                $datts = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))->get();
                $images = DB::table('images')
                ->where('title', 'like', '%'.$code.'%')->get();
              
    
              
                 return view('frontend.company')
               ->with(compact('datts'))
               ->with(compact('images'))
               ->with(compact('isthere'))
               ->with('codes', $code);
            }
        }
        else{
            return back()->with('success', 'Invalid Token');
        }
        
    }
    
    public function show($code)
    {
        
        
        $qb = DB::table('sponsor_create_fronts')
        ->select('sponsor_create_fronts.*','sponsors.company_name')
        ->join('sponsors','sponsors.id','=','sponsor_create_fronts.sponsor_id')
        ->where('sponsor_create_fronts.id','=',$code)
        ->get();
         return view('codes.show')
         ->with('qb',$qb[0]);
    }
    

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Code $code)
    {
         $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
         return view('codes.updateothers',compact('code','vips'));
    }
    
    
    
    public function custom_update(Request $request)
    { 
    foreach($request->input('firstname') as $key => $value)
    {
        
        
        if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
        {   
        // dd($request->all());
        $first =   $request->input('firstname')[$key];
        $last = $request->input('lastname')[$key];
        $title =  $request->input('title')[$key];
        $type =  $request->input('type')[$key];
        $email =    $request->input('email')[$key];
        $phone =   $request->input('contactnumber')[$key];
        $position =   $request->input('position')[$key];
        $twitter = $request->input('twitter')[$key];
        $facebook = $request->input('facebook')[$key];
        $linkedin = $request->input('linkedin')[$key];
        $organisation = $request->input('organisation');
        // $bio = $request->input('bio')[$key];
        // $abstractq = $request->input('abstractq')[$key];
        $userids = $request->input('user_id')[$key];
        
        
      
       $flight = Temp_profile::find($userids);
       $flight->firstname = $first;
       $flight->lastname = $last;
       $flight->title = $title;
       $flight->type = $type;
       $flight->email = $email;
       $flight->position = $position;
       $flight->contactnumber = $phone;
       $flight->twitter = $twitter;
       $flight->facebook = $facebook;
       $flight->linkedin = $linkedin;
       $flight->organisation = $organisation;
    //   $flight->bio = $bio;
    //   $flight->abstractq = $abstractq;
    
       $flight->save();
       
      

}


}
$splicekey = $request->input('generated_code');
$checksplicedcode = substr($splicekey,0,3);

  if($checksplicedcode === "SPR")
{
    
    //COMPANY PROFILE
    if($request->file('company_profile') !== null){
         $request->validate([
            'company_profile' => 'mimes:pdf|max:2048',
        ]);
         $file = $request->file('company_profile');
         $extension = 'spr_comp_prof_'.$splicekey.'.'.$file->extension();
         $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size =  $file->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'spr_comp_prof',
                     'size' => number_format($size),
                        ]);
    }
    //UPLOAD ADVART BANNER 
    if($request->file('sponsor_ad') !== null){
         $request->validate([
            'sponsor_ad' => 'mimes:pdf|max:5048',
        ]);
        
          $file = $request->file('sponsor_ad');
         $extension = 'spr_adv_'.$splicekey.'.'.$file->extension();
         $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
       $size =  $file->getSize();
       //  $size = $request->file('sponsor_ad')->getSize();
         $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'spr_adv_',
                     'size' => number_format($size),
                        ]);
    }
    
    //UPLOAD VIDEO
    
     if($request->file('sponsor_video') !== null){
         $request->validate([
            'sponsor_video' => 'max:4048',
        ]);
        
          $file = $request->file('sponsor_video');
         $extension = 'spr_video_'.$splicekey.'.'.$file->extension();
  $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size = $request->file('sponsor_video')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'spr_video_',
                     'size' => number_format($size),
                        ]);
    }
    
    //UPLOAD PROOF OF PAYMENT
    
     if($request->file('evidence_payment') !== null){
         $request->validate([
            'evidence_payment' => 'mimes:pdf|max:4048',
        ]);
          $file = $request->file('evidence_payment');
         $extension = 'spr_pay_'.$splicekey.'.'.$file->extension();
      $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size = $request->file('evidence_payment')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'spr_pay_',
                     'size' => number_format($size),
                        ]);
    }
    
    //UPLOAD AGREEMENT
     if($request->file('agreement') !== null){
         $request->validate([
            'agreement' => 'mimes:pdf|max:4048',
        ]);
          $file = $request->file('agreement');
         $extension = 'spr_agree_'.$splicekey.'.'.$file->extension();
      $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size = $request->file('agreement')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'spr_agree_',
                     'size' => number_format($size),
                        ]);
    }
    
    //CEO BIO
     if($request->file('ceo_bio') !== null){
         $request->validate([
            'ceo_bio' => 'mimes:pdf|max:4048',
        ]);
          $file = $request->file('ceo_bio');
         $extension = 'ceo_bio_'.$splicekey.'.'.$file->extension();
      $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size = $request->file('ceo_bio')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'ceo_bio',
                     'size' => number_format($size),
                        ]);
    }
    
    //COMPANY LOGO
     if($request->file('company_logo') !== null){
         $request->validate([
            'company_logo' => 'mimes:pdf,jpg,jpeg,png,svg|max:4048',
        ]);
          $file = $request->file('company_logo');
         $extension = 'comp_logo_'.$splicekey.'.'.$file->extension();
      $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/public/assets/uploads/sponsor', $extension);
      $size = $request->file('company_logo')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                     'path' => 'company_logo',
                     'size' => number_format($size),
                        ]);
    }
}




$codes = $request->generated_code;
 $getdetails = DB::table('temp_profiles')->where('tracking_code', $request->input('generated_code'))
 ->whereNotNull('firstname')->get();
 
//   dd($getdetails);
       return view('frontend.sponsor_summary')
           ->with(compact('getdetails'))
           ->with(compact('codes'))
           ;
}

    public function ihaveacode(Request $request)
    { 

//dd($request->all());
        foreach($request->input('firstname') as $key => $value){
            if($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL')
            {
                // dd($request);
                $first =   $request->input('firstname')[$key];
                $last = $request->input('lastname')[$key];
                $title =  $request->input('title')[$key];
                $type =  $request->input('type')[$key];
                $email =  $request->input('email')[$key];
                $organisation =  $request->input('organisation')[$key];
                $phone = $request->input('contactnumber')[$key];
                $position = $request->input('position')[$key];
                $userids = (int)$request->input('user_id')[$key];
                $twitter = $request->input('twitter')[$key];
                $facebook = $request->input('facebook')[$key];
                $linkedin = $request->input('linkedin')[$key];
                $abstractq = $request->input('abstractq')[$key];
                $bio = $request->input('bio')[$key];
                
                
                DB::table('temp_profiles')
                    ->where('id', $userids)
                    ->update([
                        'firstname' => $first,
                        'lastname' => $last,
                        'title' => $title,
                        'contactnumber' => $phone,
                        'email' => $email,
                        'organisation' => $organisation,
                        'type' => $type,
                        'twitter'=> $twitter,
                        'facebook'=> $facebook,
                        'linkedin'=> $linkedin,
                        'position' => $position,
                        'abstractq'=> $abstractq,
                        'bio' => $bio,
                       ]);
            }
        
        }
        $thecode= $request->input('codegen');
        //dd($request->generated_code);
         $isthere = DB::table('temp_profiles')
         ->where('tracking_code', $thecode)
         ->whereNotNull('firstname')->get();
              return view('frontend.ihaveacodesummary')
                   ->with(compact('isthere'))
                   ->with(compact('thecode'));
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,Code $code)
    {
       
        
        $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
        $postData = $request->except('_method', '_token', 'submit');
        // dd($postData);
        $code->update($postData);
          return redirect()->action('CodeController@others');
    }

    public function save_final(Request $request)
    {
        $codes = $request->input('code_gen');
        $getdata =  DB::table('temp_profiles')->where('tracking_code', $codes)
        ->whereNotNull('firstname')
        ->get();
    
    
       $inserts = array();
        foreach($getdata as $getd) {
           $inserts[] = [ 'project_id' => $getd->project_id,
               'firstname' => $getd->firstname, 
               'lastname' => $getd->lastname , 
               'email' => $getd->email,
               'contactnumber' => $getd->contactnumber,
               'type' => $getd->type,
               'badge_count' => 0,
               'approval' => 1,
               'title' => $getd->title,
               'position' => $getd->position,
               'organisation' => $getd->organisation,
               'tracking_code' => $codes,
               'twitter'=> $getd->twitter,
               'facebook'=> $getd->facebook,
               'linkedin'=> $getd->linkedin,
               'temp_profile_id' => $getd->id,
               'bio' => $getd->bio,
               'abstractq' => $getd->abstractq
               ]; 
        }
        
       $end = DB::table('profiles')->insert($inserts);
   
    
    function mailSent($userz){
        
        $qrCode = QrCode::size(200)->generate($userz['tracking_code']);
        $base64QRCode = base64_encode($qrCode);
            
            
        $user = [
            'name' => $userz['title'].' '.$userz['firstname'].' '.$userz['lastname'],
            'email' => $userz['email'],
            'tracking_code' => $userz['tracking_code'],
            'base64QRCode' => $base64QRCode,
            'type' => $userz['type']
        ];
        
    
        $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
        
        try {
                   Mail::send([], [], function ($message) use ($user, $pdf) {
                        $message->to($user['email'])
                            ->subject('NIES 2025 '.strtoupper($user['type']).' REGISTRATION')
                            ->attachData($pdf->output(), 'qrcode.pdf', [
                                'mime' => 'application/pdf',
                            ]);
                    });
                    
                    // Email sent successfully
                    // You can log success or perform other actions here if needed
                
                } catch (\Exception $e) {
                    // An error occurred while sending the email
                    // Log the error or perform appropriate error handling
                    \Log::error('Error sending email: ' . $e->getMessage());
                    
                    // Optionally, you can notify the user about the error
                    // For example, if this is part of a web request, you can return a response
                    
                    
                    
                    // return response()->json(['error' => 'An error occurred while sending the email. Please try again later.'], 500);
                }
      }
      
      
      
        $getcode_idd = DB::table('temp_profiles')->where('tracking_code', $codes)->get()->toArray();  
        
        
        
        foreach($getcode_idd as $getd)
        {
           $user = Temp_profile::find($getd->id)->toArray();
           $work = mailSent($user);
           $congCheck = $user['type'];
          
        }
     
    
        foreach($getcode_idd as $getd)
        {
           $delet = DB::table('temp_profiles')->where('id', $getd->id)->delete();
        }
        
        
        
        $upcode = $codes.'delz0';
        $fetchCodeId = DB::table('codes')->where('generated_code', $codes)->pluck('id')->first();
        $codeUpdate = DB::table('codes')
                      ->where('id', $fetchCodeId)
                      ->update(['generated_code' => $upcode]);
                      
        
        $shareButtons = \Share::page(
            'https://reg.nigeriaenergysummit.com/social_media.jpg',
            'Nigeria International Energy Summit 2025'
        )
        ->facebook()
        ->twitter()
        ->linkedin()
        ->telegram()
        ->whatsapp();
                      
        if($congCheck == 'speaker'){
        return view('ihaveacode.general' ,compact('shareButtons','congCheck'));
        }elseif($congCheck == 'visitor'){
        return view('ihaveacode.general',compact('shareButtons','congCheck'));
        }elseif($congCheck == 'media'){
        return view('ihaveacode.general',compact('shareButtons','congCheck'));
        }elseif($congCheck == 'vip'){
        return view('ihaveacode.general',compact('shareButtons','congCheck'));
        }elseif($congCheck == 'sponsor'){
        return view('ihaveacode.general',compact('shareButtons','congCheck'));
        }else{
            
             
         $shareButtons = \Share::page(
            'https://reg.nigeriaenergysummit.com/social_media.jpg',
            'Nigeria International Energy Summit 2025'
        )
        ->facebook()
        ->twitter()
        ->linkedin()
        ->telegram()
        ->whatsapp();
        
        return view('ihaveacode.general',compact('congCheck','shareButtons'));  
    
       // return view('ihaveacode.general',compact('shareButtons'));    
        }
        
    }


    public function sponsor_save_final(Request $request)
    {
        $codes = $request->input('code_gen');
        $getdata =  DB::table('temp_profiles')->where('tracking_code', $codes)
        ->whereNotNull('firstname')
        ->get();
       
        foreach($getdata as $getd) {
                $inserts[] = [ 'project_id' => $getd->project_id,
               'firstname' => $getd->firstname, 
               'lastname' => $getd->lastname , 
               'email' => $getd->email,
               'contactnumber' => $getd->contactnumber,
               'type' => $getd->type,
               'badge_count' => 0,
               'approval' => 1,
               'title' => $getd->title,
               'position' => $getd->position,
               'organisation' => $getd->organisation,
               'tracking_code' => $codes,
               'twitter'=> $getd->twitter,
               'facebook'=> $getd->facebook,
               'linkedin'=> $getd->linkedin,
               'bio' => $getd->bio,
               'abstractq' => $getd->abstractq
               ]; 
        }
        
        $end = DB::table('profiles')->insert($inserts);
        
        
        function mailSent($userz){
        
        $qrCode = QrCode::size(200)->generate($userz['tracking_code']);
        $base64QRCode = base64_encode($qrCode);
            
            
        $user = [
            'name' => $userz['title'].' '.$userz['firstname'].' '.$userz['lastname'],
            'email' => $userz['email'],
            'tracking_code' => $userz['tracking_code'],
            'base64QRCode' => $base64QRCode,
            'type' => $userz['type']
        ];
        
    
        $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
    
        // Mail::send([], [], function ($message) use ($user, $pdf) {
        //     $message->to($user['email'])
        //         ->subject('NIES 2025 '.strtoupper($user['type']).' REGISTRATION')
        //         ->attachData($pdf->output(), 'qrcode.pdf', [
        //             'mime' => 'application/pdf',
        //         ]);
        // });
        
        try {
                Mail::send([], [], function ($message) use ($user, $pdf) {
                    $message->to($user['email'])
                        ->subject('NIES 2025 '.strtoupper($user['type']).' REGISTRATION')
                        ->attachData($pdf->output(), 'qrcode.pdf', [
                            'mime' => 'application/pdf',
                        ]);
                });
                    
                    // Email sent successfully
                    // You can log success or perform other actions here if needed
                
                } catch (\Exception $e) {
                    // An error occurred while sending the email
                    // Log the error or perform appropriate error handling
                    \Log::error('Error sending email: ' . $e->getMessage());
                    
                    // Optionally, you can notify the user about the error
                    // For example, if this is part of a web request, you can return a response
                    
                    
                    
                    // return response()->json(['error' => 'An error occurred while sending the email. Please try again later.'], 500);
                }
        

      }
      
      
      
        $getcode_idd = DB::table('temp_profiles')->where('tracking_code', $codes)->get()->toArray();  
        
        
        
        foreach($getcode_idd as $getd)
        {
           $user = Temp_profile::find($getd->id)->toArray();
           //$work = mailSent($user);
          
        }
        
        //Trash Code
        $updatecode = $codes.'sprdel0';
        
        $getcode_id = DB::table('sponsor_create_fronts')->where('generated_code', $codes)->pluck('id');
        $affected = DB::table('sponsor_create_fronts')
                      ->where('id', $getcode_id)
                      ->update(['generated_code' => $updatecode]);
                      
          $getcode_idd = DB::table('temp_profiles')->where('tracking_code', $codes)->get();   
        foreach($getcode_idd as $getd)
        {
        $delet = DB::table('temp_profiles')->where('id', $getd->id)->delete();
        }
    
        return view('ihaveacode.sponsor');
        
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
    public function speakercode()
    {
        // $codes = Code::latest()->where('speaker','!=',null)->get();
        // $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->where('speaker','!=',null)
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')
            ->latest()->get();
        return view('codes.speakers', compact('vips'));
    }
    
    public function mediacode()
    {
        // $codes = Code::latest()->where('speaker','!=',null)->get();
        // $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->where('media','!=',null)
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')
            ->latest()->get();
        return view('codes.media', compact('vips'));
    }
    public function floorcode()
    {
        // $codes = Code::latest()->where('speaker','!=',null)->get();
        // $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->where('exhibitor','!=',null)
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')
            ->latest()->get();
        return view('codes.floor', compact('vips'));
    }
    public function salescode()
    {
        $codes = Code::latest()->get();
        $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
        return view('codes.sales', compact('codes', 'vips', 'sponsors'));
    }
    public function sponsorcode()
    {
        $codes = Code::latest()->get();
        $sponsors = Sponsor::latest()->get();
        $vips = DB::table('codes')
            ->select('codes.*', 'users.name')
            ->join('users', 'users.id', '=', 'codes.create_user_id')->latest()->get();
        return view('codes.sponsorsales', compact('codes', 'vips', 'sponsors'));
    }
    public function sponsorsales()
    {
        if (Auth::check()) {
            
            
            $data = DB::table('sponsor_create_fronts')
            ->select('sponsor_create_fronts.*','sponsors.company_name','users.name')
            ->join('sponsors','sponsors.id','=','sponsor_create_fronts.sponsor_id')
            ->join('users','users.id','=','sponsor_create_fronts.create_user_id')
            ->latest()->get();
            return view('codes.salesindex',compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    
    public function catalogue()
    {
        return view('codes.catalogue-reg');
    }
    public function catalogue_create(Request $request){
    
        $key = 0;
        $code = 'ctg_' . Str::random(11);
        
        
        $insert = [
            'firstname' =>   $request->input('firstname')[$key],
            'lastname' => $request->input('lastname')[$key],
            'email' =>  $request->input('email')[$key],
            'organisation' =>  $request->input('organisation'),
            'organisation_address' =>  $request->input('organisation_address'),
            'type' =>  'Full Page',
            'phone' => $request->input('contactnumber')[$key],
            'code' =>  $code
        ];
        
        
        $rate = DB::table('exchange_rate')->where('status','=','Active')->first()->rate;
        $type = $request->input('catalog');
        $price =  2000 * $rate;
        
        DB::table("catalogs")->insert($insert);
        
        
        $sum =[
            'firstname' => $request->input('firstname')[$key],
            'lastname' => $request->input('lastname')[$key],
            'pass_type' => $request->input('catalog'),
            'organisation' =>  $request->input('organisation'),
            'qty' => 1,
            'email' => $request->input('email')[$key],
            'price' => $price,
            'code' => $code,
            'type' => 'Full Page'
            ];
            
            
            
        return view('codes.catalogue_summary',compact('sum'));
        
    }
}

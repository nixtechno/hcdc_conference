<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
use Session;

class ExhibitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     
     function __construct()
    {
        $this->middleware('permission:exhibitor-list', ['only' => ['index']]);
        $this->middleware('permission:booth-list', ['only' => ['manager']]);
    }
    public function index(){
        //$exhibit = DB::table('blocks')->paginate(15);
        $exhibit = DB::table('blocks')->orderBy('block_no','asc')->orderBy('status','asc')->paginate(15);
        return view('exhibition.summary')->with('exhibit',$exhibit);
        // compact('exhibit'))
    }
    
    public function manager(){
        //$exhibit = DB::table('blocks')->paginate(15);
        $exhibit = DB::table('blocks')->orderBy('status','desc')->paginate(15);
        return view('exhibition.manager')->with('exhibit',$exhibit);
        // compact('exhibit'))
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        dd('hello');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateExhibitStore(Request $request){
        
        
        function randomPassword(){
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array();
            $alphaLength = strlen($alphabet) - 1;
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        
        $track = randomPassword();
        
        $block = $request->input('block_no');
        $name = $request->input('company_name');
        $abbr = $request->input('abbr');
        
        if($request->input('description') == null){
            
            $desc = ' ';
        }else{
            $desc = $request->input('description');
        }
        $status = $request->input('status');
        
        
        if($status == 'pending_reserve'){
            
            $date = date('Y-m-d h:i:s');
            $convdate = strtotime($date);
            $date_trans = strtotime("+1 day", $convdate);
            $reserve_till = date('Y-m-d', $date_trans);
            
            $address = $request->input('address');
            $contact = $request->input('contact');
            $website = $request->input('website');
            $email = $request->input('email');
            $country = $request->input('country');
            $contact_name = $request->input('contact_fname');
            $contact_lname = $request->input('contact_lastname');
            $twitter = $request->input('twitter');
            $facebook = $request->input('facebook');
            $instagram = $request->input('instagram');
            $youtube = $request->input('youtube');
            
            DB::table('occupant_data')
            ->updateOrInsert(
                ['block_id' => $block],
                [
                    'block_name' => $name,
                    'tracking_code' => $track,
                    'description' => $desc,
                    'company_name' => $name,
                    'address' => $address,
                    'contact' => $contact,
                    'website' => $website,
                    'email' => $email,
                    'country' => $country,
                    'contact_name' => $contact_name,
                    'contact_lname' => $contact_lname,
                    'twitter' => $twitter,
                    'facebook' => $facebook,
                    'instagram' => $instagram,
                    'youtube' => $youtube,
                    'reserved_to_date' => $reserve_till
                ]
            );
            
            DB::table('blocks')
            ->updateOrInsert(
                ['block_no' => $block],
                [   'status' => $status,
                    'occupant' => $name,
                    'abbr' => $abbr
                ]
            );
            
            if($request->file('company_video') !== null){
                $request->validate([
                    'video' => 'required|mimes:mp4|max:30024',
                ]);
                $file = $request->company_video;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/nigeriaenergysum/public_html/exhibition/videos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('block_id', $block)->update(['video' => $extension]);
            }
            
            if($request->file('company_logo') !== null){
                $request->validate([
                    'company_logo' => 'required|mimes:jpg,jpeg,png|max:1024',
                ]);
                $file = $request->company_logo;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/nigeriaenergysum/public_html/exhibition/logos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('block_id', $block)->update(['logo' => $extension]);
            }
            
            return redirect()->back();
        }else{
            $address = $request->input('address');
            $contact = $request->input('contact');
            $website = $request->input('website');
            $email = $request->input('email');
            $country = $request->input('country');
            $contact_name = $request->input('contact_fname');
            $contact_lname = $request->input('contact_lastname');
            $twitter = $request->input('twitter');
            $facebook = $request->input('facebook');
            $instagram = $request->input('instagram');
            $youtube = $request->input('youtube');
            
            DB::table('occupant_data')
            ->updateOrInsert(
                ['block_id' => $block],
                [
                    'block_name' => $name,
                    'tracking_code' => $track,
                    'description' => $desc,
                    'company_name' => $name,
                    'address' => $address,
                    'contact' => $contact,
                    'website' => $website,
                    'email' => $email,
                    'country' => $country,
                    'contact_name' => $contact_name,
                    'contact_lname' => $contact_lname,
                    'twitter' => $twitter,
                    'facebook' => $facebook,
                    'instagram' => $instagram,
                    'youtube' => $youtube,
                    'reserved_to_date' => null
                ]
            );
            
            DB::table('blocks')
            ->updateOrInsert(
                ['block_no' => $block],
                [   'status' => $status,
                    'occupant' => $name,
                    'abbr' => $abbr
                ]
            );
            
            if($request->file('company_video') !== null){
                $request->validate([
                    'video' => 'required|mimes:mp4|max:30024',
                ]);
                $file = $request->company_video;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/nigeriaenergysum/public_html/exhibition/videos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('block_id', $block)->update(['video' => $extension]);
            }
            
            if($request->file('company_logo') !== null){
                $request->validate([
                    'company_logo' => 'required|mimes:jpg,jpeg,png|max:1024',
                ]);
                $file = $request->company_logo;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/nigeriaenergysum/public_html/exhibition/logos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('block_id', $block)->update(['logo' => $extension]);
            }
            
            return redirect()->back();
        }
        
    }
    
    public function store(Request $request){
        
        $restype = $request->input('type');
        $block_id = $request->input('block_id');
        $block_name = 'Space '.$block_id;
        
        function randomPassword(){
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array();
            $alphaLength = strlen($alphabet) - 1;
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        
        $verify_block = DB::table('blocks')->where('block_no', $block_id)->get();
        
        if($verify_block->isEmpty()){
            die('Invalid Block, please select a valid block');
        }else{
            $track = randomPassword();
        if($restype == 'pay'){
            $date = date('Y-m-d h:i:s');
            $stats = 'Active';
            
            $affected = DB::table('block_desc')->where('block_no', $block_id)->get();
            $cross_check = DB::table('occupant_data')->where('block_id', $block_id)->get();
            $conv = DB::table('exchange_rate')->where('status', $stats)->get();
            
            if($cross_check->isEmpty()){
                
                DB::table('temp_profiles')->insert([
                    'title' => $request->input('title'),
                    'firstname' => $request->input('firstname'),
                    'lastname' => $request->input('lastname'),
                    'email' => $request->input('email'),
                    'type' => 'EXHIBITOR',
                    'organisation'=>$request->input('company_name'),
                    'contactnumber'=>$request->input('contact'),
                    'location' => $request->input('country'),
                    'approval'=>0,
                    'badge_count'=>0,
                    'tracking_code'=>$track,
                    'project_id'=>2,
                    'created_at'=>$date
                ]);
                $temp = DB::table('temp_profiles')->where('tracking_code', $track)->get();
                
                $session_data = [
                    'title' => $request->input('title'),
                    'firstname' => $request->input('firstname'),
                    'lastname' => $request->input('lastname'),
                    'email' => $request->input('email'),
                    'type' => 'EXHIBITOR',
                    'tracking_code' => $track,
                    'organisation'=>$request->input('company_name'),
                    'contactnumber'=>$request->input('contact'),
                    'location' => $request->input('country'),
                    'block_id' => $block_id,
                    'temp_profile_id' => $temp[0]->id
                ];
                
                
                session()->put('sess_data', $session_data);
                
                $total_data = [
                    'country'=>$request->input('country'),
                    'lastname'=>$request->input('lastname'),
                    'firstname'=>$request->input('firstname'),
                    'email'=>$request->input('email'),
                    'tracking_code'=>$track
                ];
                $block_desc = DB::table('block_desc')->where('block_no', $block_id)->get();
                return view('codes.exhibition_summary')->with('block',$block_id)->with('dateorder',$date)->with('cost',$block_desc)->with('summary',$total_data)->with('conv',$conv)
                ->with('temp_profile',$temp);
            }else{
                return '<h2>Already booked</h2>';
            }
        }
        else if($restype == 'reserve'){
            $stats = 'Active';
            $date = date('Y-m-d h:i:s');
            $convdate = strtotime($date);
            $date_trans = strtotime("+1 day", $convdate);
            $reserve_till = date('Y-m-d', $date_trans);
            
            $beforeData = DB::table('occupant_data')->where('block_id',$block_id)->get();
            if(count($beforeData) > 0){
                return '<h1>Already Reserved</h1>';
            }else{
                DB::table('temp_profiles')->insert([
                    'title' => $request->input('title'),
                    'firstname' => $request->input('firstname'),
                    'lastname' => $request->input('lastname'),
                    'email' => $request->input('email'),
                    'type' => 'EXHIBITOR',
                    'organisation'=>$request->input('company_name'),
                    'contactnumber'=>$request->input('contact'),
                    'location' => $request->input('country'),
                    'approval'=>0,
                    'badge_count'=>0,
                    'tracking_code'=>$track,
                    'project_id'=>2,
                    'created_at'=>$date
                ]);
                
                $temp_profile = DB::table('temp_profiles')->where('tracking_code', $track)->get();
                
                DB::table('occupant_data')->insert([
                  'block_id' => $block_id,
                  'block_name' => $block_name,
                  'company_name'=> $request->input('company_name'),
                  'con_number' => $request->input('contact'),
                  'con_email' => $request->input('email'),
                  'contact_name' => $request->input('firstname'),
                  'contact_lname' => $request->input('lastname'),
                  'country' => $request->input('country'),
                  'tracking_code'=> $track,
                  'status'=> 'pending',
                  'temp_profile_id'=>$temp_profile[0]->id,
                  'created_at'=>$date,
                  'reserved_to_date'=>$reserve_till
                ]);
                
                
                $affected = DB::table('blocks')->where('block_no', $request->block_id)->update(['occupant' => $request->input('company_name'),'status' => 'pending_reserve']);
                
                $code = DB::table('occupant_data')->where('tracking_code', $track)->get();
                
                $users = DB::table('occupant_data')->where('tracking_code', $track)->get();
                
                $array = json_decode(json_encode($users), true);
                $user = ($array[0]);
                
                Mail::send('emails.exhibition_reservation', $user, function($message) use ($user) {
                    $message->to($user['con_email']);
                    $message->subject('NIES 2022 EXHIBITION RESERVATION');
                });
        
                $conv = DB::table('exchange_rate')->where('status', $stats)->get();
                $temp_profile = DB::table('temp_profiles')->where('tracking_code', $track)->get();
                $price = DB::table('block_desc')->where('block_no', $request->block_id)->get();
                return view('codes.exhibition_invoice')
                ->with('cost', $price)
                ->with('conv',$conv)
                ->with('block',$block_id)
                ->with('temp',$temp_profile)
                ->with('summary', $code);
                }
            }   
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id){
        
        $getid = $id;
        return view('codes.exhibition_buy')->with('idd', $getid);
    }
    
    
    public function prebuy(Request $request)
    {
      die('Alive'); 
    }
    
    public function reservation($id)
    {
        dd('$id');
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){
        $getid = $id;
        return view('frontend.exhibitbooking')->with('idd', $getid);
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        dd('hello');
    }
    
    public function updateExhibitor(Request $request){
        $track = $request->track_id;
        
        $allData = DB::table('occupant_data')->where('tracking_code', $track)->get();
        $temp_pro = DB::table('temp_profiles')->where('tracking_code', $track)->get();
        $verifyTrack = DB::table('profiles')->where('tracking_code', $track)->get();
        
        //dd($verifyTrack);
        
        if($verifyTrack->isEmpty()){
            
            if($request->file('company_video') !== null){
                $request->validate([
                    'company_video' => 'required|mimes:mp4|max:30024',
                ]);
                $file = $request->company_video;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/oluwafemioluwole/public_html/exhibition/exhibits/videos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('tracking_code', $track)->update(['video' => $extension]);
            }
            
            if($request->file('company_logo') !== null){
                $request->validate([
                    'company_logo' => 'required|mimes:jpg,jpeg,png|max:1024',
                ]);
                $file = $request->company_logo;
                $extension = 'exh_'.$track.'.'.$file->extension();
                $getlocation = $file->move('/home/oluwafemioluwole/public_html/exhibition/exhibits/logos/', $extension);
                $size = $file->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'exh',
                    'size' => number_format($size),
                ]);
                DB::table('occupant_data')->where('tracking_code', $track)->update(['logo' => $extension]);
            }
            
            
            
            // send form after upload
            $description = $request->company_bio;
            $address = $request->company_address;
            $email = $request->company_email;
            $contact = $request->company_contact;
            $created_data = date('Y-m-d h:i:s');
            $web = $request->company_website;
            
            $arr_contact = $request->input('exhibitor_contact');
            
            foreach($arr_contact as $key => $value){
                $exh_contact = $request->input('exhibitor_contact')[$key];
                $exh_title = $request->input('exhibitor_title')[$key];
                $exh_firstname = $request->input('exhibitor_firstname')[$key];
                $exh_lastname = $request->input('exhibitor_lastname')[$key];
                $exh_website = $web;
                $exh_email  = $request->input('exhibitor_email')[$key];
                $exh_addr = $request->input('exhibitor_address')[$key];
                $exh_facebook = null;
                $exh_twitter = null;
                $exh_linkedin = null;
                $exh_bio = $description;
                
                DB::table('profiles')->insert([
                    'title' => $exh_title,
                    'firstname' => $exh_firstname,
                    'lastname' => $exh_lastname,
                    'email' => $exh_email,
                    'type' => 'EXHIBITOR',
                    'organisation'=> $allData[0]->company_name,
                    'position'=> null,
                    'contactnumber'=>$allData[0]->con_number,
                    'twitter'=>$exh_twitter,
                    'facebook'=>$exh_facebook,
                    'linkedin'=>$exh_linkedin,
                    'location' => $temp_pro[0]->location,
                    'approval'=>1,
                    'badge_count'=>0,
                    'tracking_code'=>$track,
                    'bio'=>null,
                    'project_id'=>2,
                    'created_at' => $created_data,
                    'temp_profile_id'=>$temp_pro[0]->id
                ]);
                
                // update occupant data with approved details
                DB::table('occupant_data')->where('tracking_code', $track)
                ->update(['description' => $description,'website'=>$web,'company_name'=>$allData[0]->company_name,'contact'=>$contact,'address'=>$address,'email'=>$email]);
            };
            
            return view('frontend.exhibition_data_success');
        }else{
            return '<h1>Exhibition tracking code already used</h1>';
        }
    }
    
    public function updateApproval(Request $request){
        
        $block_no = $request->input('block_id');
        $type_upd = $request->input('update_type');
        $allData = DB::table('occupant_data')->where('block_id', $block_no)->get();
        if(!$allData->isEmpty()){
            $track = $allData[0]->tracking_code;
            $temp_to = DB::table('temp_profiles')->where('tracking_code', $track)->get();
            if(!$temp_to->isEmpty()){
                // move data to profiles_table
                
                if($type_upd == 'pending_reserve'){
                    DB::table('blocks')->where('block_no', $block_no)->update(['status' => 'reserved']);
                    DB::table('occupant_data')->where('block_id', $block_no)->update(['status' => 'reserved']);
                    $users = DB::table('occupant_data')->where('tracking_code', $track)->get();
                    $array = json_decode(json_encode($users), true);
                    $user = ($array[0]);
                    
                    Mail::send('emails.exhibition_reserve_confirm', $user, function($message) use ($user) {
                        $message->to($user['con_email']);
                        $message->subject('NIES 2022 EXHIBITION RESERVATION CONFIRMED');
                    });
                    
                }else if($type_upd == 'pending_book'){
                    $title = $temp_to[0]->title;
                    $fname = $temp_to[0]->firstname;
                    $lname = $temp_to[0]->lastname;
                    $email_temp = $temp_to[0]->email;
                    $type_temp = $temp_to[0]->type;
                    $organisation_temp = $temp_to[0]->organisation;
                    $position_temp = $temp_to[0]->position;
                    $contact_temp = $temp_to[0]->contactnumber;
                    $loc_temp = $temp_to[0]->location;
                    $badge_temp = $temp_to[0]->badge_count;
                    $approval_temp = $temp_to[0]->approval;
                    $tracking_temp = $temp_to[0]->tracking_code;
                    $project_temp = $temp_to[0]->project_id;
                    $created_temp = $temp_to[0]->created_at;
                    $temp_profile_id = $temp_to[0]->id;
                    
                    DB::table('profiles')->insert([
                        'title' => $title,
                        'firstname' => $fname,
                        'lastname' => $lname,
                        'email' => $email_temp,
                        'type' => $type_temp,
                        'organisation'=>$organisation_temp,
                        'position'=>$position_temp,
                        'contactnumber'=>$contact_temp,
                        'location' => $loc_temp,
                        'approval'=>1,
                        'badge_count'=>$badge_temp,
                        'tracking_code'=>$tracking_temp,
                        'project_id'=>$project_temp,
                        'created_at' => $created_temp,
                        'temp_profile_id'=>$temp_profile_id
                    ]);
                    
                    DB::table('blocks')->where('block_no', $block_no)->update(['status' => 'booked']);
                    DB::table('occupant_data')->where('block_id', $block_no)->update(['status' => 'booked']);
                    
                    $users = DB::table('occupant_data')->where('tracking_code', $track)->get();
                    $array = json_decode(json_encode($users), true);
                    $user = ($array[0]);
                    
                    Mail::send('emails.exhibition_book_confirm', $user, function($message) use ($user) {
                        $message->to($user['con_email']);
                        $message->subject('NIES 2022 EXHIBITION BOOKING CONFIRMED');
                    });
                }
            }else{
                return '<h2>invalid tracking code</h2>';
            }
            
        }else{
            return 'Empty block data';
        }
        //$exhibit = DB::table('blocks')->orderBy('status','desc')->paginate(15);
        return redirect()->back();
    }
    
    public function updateblockform($id) {
        $newData = DB::table('occupant_data')->where('block_id',$id)->get();
        
        $status = DB::table('blocks')->where('block_no',$id)->get();
        
        return view('exhibition.update')->with('id', $id)->with('data',$newData)->with('stats',$status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id){
       dd('hello');
    }
}
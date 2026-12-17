<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\DataTables\ProfilesDataTable;
use Intervention\Image\ImageManager;
use App\Exports\ProfilesExport;
use App\Exports\CodeExport;
use App\Exports\TransaxtnExport;
use App\Exports\ActivitylogExport;
use App\Exports\PendingExport;
use App\Imports\ProfilesImport;
use Maatwebsite\Excel\Facades\Excel;
Use Auth;
use Image;
use File;
use Session;
use DB;
use Mail;
use DataTables;
use PDF;
use App\Models\Activitylog;
use App\Models\Invoice;
use App\Models\Badge_to_profile;
use App\Models\Sponsors_to_profile;
use App\Models\Sponsor;
use App\Models\Temp_profile;
// use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Str; 

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    function __construct()
    {
        $this->middleware('permission:profile-list|profile-create|profile-edit|profile-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:profile-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:profile-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:profile-delete', ['only' => ['trash']]);
        $this->middleware('permission:finance-approve', ['only' => ['approve']]);
    }

    public function index(Request $request)
    {
        Profile::removeDuplicates();
        
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            $projects = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                // ->where('project_id', '=', session('project_id'))
                ->latest()->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }elseif (Str::contains(Str::lower($row['position']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.index',compact('tcount','acount','pcount','projects'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    
    public function pendingProfiles(Request $request)
    {
        
        if (Auth::check()) {
            if ($request->ajax()) {

                $data = DB::table('temp_profiles')->where('project_id',env('PROJECT_ID'))->latest()->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['contactnumber']), Str::lower($request->get('search')))) {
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

        return view('profiles.pending')
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    
    public function create()
    {
        // $profiles = DB::table('profiles')->latest(8);
        $profiles = Profile::where('project_id', '=', session('project_id'))->latest()->paginate(8);
        $sponsor = Sponsor::latest()->get();
        $projects = DB::table('projects')
        ->where('id', '=', session('project_id'))
        ->first();
        
        return view('profiles.create', compact('profiles','sponsor','projects'));
    }
    

    // public function approve(){
        
    //     if (Auth::check()) {

    //         $data = DB::table('temp_profiles')
    //         // ->where('project_id', '=', session('project_id'))
    //         ->whereNotNull('firstname')->latest()->paginate(10);
    //         return view('profiles.approve', compact('data'));
    //     } else {
    //         return redirect()->action('HomeController@index');
    //     }
    // }
    
    
    public function export()
    {
        return Excel::download(new ProfilesExport, 'profiles.xlsx');
    }
    
    
     public function transaxtn()
    {
        return Excel::download(new TransaxtnExport, 'cardpayments.xlsx');
    }
    
    
 public function codesexport()
    {
        return Excel::download(new CodeExport, 'codes.xlsx');
    }
    
    public function pendingexport()
    {
        return Excel::download(new PendingExport, 'pending.xlsx');
    }
    
  public function activityexport()
    {
        return Excel::download(new ActivitylogExport, 'activitylogs.xlsx');
    }

    public function restore($id)
    {
        Profile::withTrashed()->find($id)->restore();
        return back();
    }

    public function trash(Request $request) 
    {
            if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            $data = Profile::onlyTrashed()->latest()->where('project_id', '=', session('project_id'))->paginate(10);
            $projects = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();
                // if ($request->ajax()) {
                //     $data = Profile::onlyTrashed()->get();
                //     return DataTables::of($data)
                //         ->addIndexColumn()
                //         ->make(true);
                // }

                return view('profiles.trash',compact('data','tcount','pcount','acount','projects'));
            } else {
                return redirect()->action('HomeController@index');
            }
    }
    
    public function import(Request $request)
    {

        $arra = Excel::toArray(new ProfilesImport, request()->file('file'));
        
        
        foreach ($arra as $rowd) {
            foreach ($rowd as $row) {
                
                $profile = new Profile();
                $profile->title = $row['title'];
                $profile->firstname = $row['firstname'];
                $profile->lastname = $row['lastname'];
                $profile->email = $row['email'];
                $profile->type = $row['type'];
                $profile->organisation = $row['organisation'];
                $profile->position = $row['position'];
                $profile->contactnumber = $row['contactnumber'];
                $profile->approval = 1;
                $profile->badge_count = 0;
                $profile->project_id = session('project_id');
                $profile->save();
            }
        }
        return back();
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
        $profile->approval = 1;
        $profile->location = $request->input('location');
        $profile->badge_count = 0;
        $profile->project_id = session('project_id');
        $btn = $request->input('kat');
        $profile->save();
        if ($btn == 'front'
        ) {
            $fullname = $request->input('firstname') . ' ' . $request->input('lastname');
            $action = new Activitylog();
            $action->activity = 'Added  Profile' . ' : ' . $fullname;
            $action->user_id = 28090;
            $action->save();
            $message = 1;
            return redirect()->action('FrontController@pay')->with('message', $message);
        } else {

            $fullname = $request->input('firstname') . ' ' . $request->input('lastname');
            $action = new Activitylog();
            $action->activity = 'Added  Profile' . ' : ' . $fullname;
            $action->user_id = Auth::user()->id;
            $action->save();
            return redirect()->action('ProfileController@index');
        }
        
        
    }



    

    /**
     * Display the specified resource.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function show(Profile $profile)
    {
        $bgg = DB::table("profiles")
        ->where("id", $profile['id'])
        // ->where('project_id', '=', session('project_id'))
        ->get();
        
        foreach ($bgg as $key => $value) {
            $bg = $value->type;
        }

        // dd($bg);
        if ($bg == 'VIP') {
            $msgg = 'vip';
        } else if ($bg == 'Delegate') {
            $msgg = 'delegate';
        } else if ($bg == 'STAFF') {
            $msgg = 'staff';
        } else if ($bg == 'MEDIA') {
            $msgg = 'media';
        } else if ($bg == 'Team') {
            $msgg = 'team';
        } else if ($bg == 'SUPPORT') {
            $msgg = 'support';
        } else if ($bg == 'ICT') {
            $msgg = 'ict';
        }else if ($bg == 'Medic') {
            $msgg = 'medical';
        } else {
            $msgg = 'loc';
        }

        $msg = $bg;
        
        $del_count = DB::table("delegate_carts")->where("id", $profile['profile_id'])->count();
        $events = DB::table("delegate_carts")->where("tracking_code", $bgg[0]->tracking_code)->get();
        // if($del_count > 0){
            // dd($del_count);
            // $delegate = DB::table("delegate_carts")->where("id", $profile['profile_id'])->get();
            // return view('profiles.show', compact('profile','msg','delegate'));
        // }else{
            // dd($del_count);
         return view('profiles.show', compact('profile','msg','events'));
        // }
        
    }

    public function printBadge(Profile $profile)
    {
        $pd = new Badge_to_profile();
        $pd->badge_id = Auth::user()->id;
        $pd->profile_id = $profile['id'];
        $pd->project_id = 1;
        $pd->user_id = Auth::user()->id;
        $pd->save();


      
        Profile::where('id', $profile->id)
        ->update(['badge_count' => DB::raw('badge_count+1')]);
        
        $check = DB::table('profiles')->select('type')->where('id', $profile->id)->first();
        $type = strtoupper($check->type);

  
        
        // if($type == 'VISITOR' or $type == 'HUAWEI GUEST'){
        //     return view('profiles.visitor_badge', compact('profile'));
        // }
        // if($type == 'VENDOR' or $type == 'USHER' or $type == 'PROTOCOL' or $type == 'AD HOC' or $type == 'SUPPORT'){
        // }elseif($type == 'VENDOR' or $type == 'TEAM' or $type == 'USHER'){
            // return view('profiles.o_badge', compact('profile'));
        // }else{


        //$profile = Profile::find($id);

        // get previous user id
        $previous = Profile::where('id', '<', $profile->id)->max('id');

        // get next user id
        $next = Profile::where('id', '>', $profile->id)->min('id');

     
     
       // return view::make('profiles.badge')->with('previous', $previous)->with('next', $next);
            return view('profiles.badge', compact('profile', 'previous', 'next'));
        
    }
    public function printCertificate(Profile $profile)
    {
        return view('profiles.certificate', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function edit(Profile $profile)
    {
        $profil = Profile::find($profile);
        return response()->json($profil);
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
        $postData = $request->except('_method', '_token', 'submit');
        $profile->update($postData);
        
        // dd($profile->tracking_code);
        
        $user = Profile::find($profile->id)->toArray();
        
        try {
                    Mail::send('emails.confirm', $user, function($message) use ($user) {
                    $message->to($user['email']);
                    $message->subject('NIES 2022 REGISTRATION');});
                    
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
                
        return redirect()->action('ProfileController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Profile  $profile
     * @return \Illuminate\Http\Response
     */


    public function delete_p($id)
    {
        Profile::find($id)->delete();

        return back();
    }
    
    public function pending_delete($id)
    {
        Temp_profile::find($id)->delete();

        return back();
    }



     public function destroytrash($id)
    {
        Profile::onlyTrashed()->find($id)->forceDelete();

        return back();
    }


    public function destroy($id)
    {
        Profile::find($id)->delete();
        DB::table("sponsors_to_profiles")->where("profile_id", $id)->delete();
        return response()->json(['success' => "Profile Deleted successfully.", 'tr' => 'tr_' . $id]);
    }

    public function settings()
    {
        $affected = DB::table('profiles')->where('tracking_code', '=', 'SPR70U000S0Gwu3RL11')->update(array('organisation'=> 'PLATFORM PETROLEUM'));
        return back();
    }
    // public function settings2()
    // {
    //     $min = '2021-06-07 17:42:01';
    //     $max = '2021-06-07 23:42:01';
    //     $affected = DB::table('attendances')->whereBetween('created_at', [$min, $max])->update(array('status' => 3));
    //     dd($affected);
    //     return back();
    // }
    // public function settings2()
    // {
    //     $min = '2021-06-0 717:42:01';
    //     $max = '2021-06-08 23:42:01';
    //     $affected = DB::table('attendances')->whereBetween('created_at', [$min, $max])->update(array('status' => 3));
    //     dd($affected);
    //     return back();
    // }
    
    
    public function move(Request $request)
    {
    $codes = $request->input('code_gen');
    // dd($codes);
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
           ]; 
}
// dd($inserts);
$end = DB::table('profiles')->insert($inserts);
$delet = DB::table('temp_profiles')->where('tracking_code', $codes)->delete();

    return back();

}
    public function speaker(Request $request)
    {
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                ->where('type','=','SPEAKER')
                ->latest()
                ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.speaker',compact('tcount','acount','pcount'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    public function media(Request $request)
    {
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                ->where('type','=','MEDIA')
                ->latest()
                ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.media',compact('tcount','acount','pcount'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    public function account(Request $request)
    {
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                ->latest()
                ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.account',compact('tcount','acount','pcount'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    public function floor(Request $request)
    {
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                ->where('type','=','EXHIBITOR')
                ->latest()
                ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.floor',compact('tcount','acount','pcount'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
    public function sales(Request $request)
    {
        if (Auth::check()) {
            $tcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
            $pcount = Profile::where('approval', '=', 0)->where('project_id', '=', session('project_id'))->count();
            $acount = Profile::where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count();
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)
                ->latest()
                ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('profiles.sales',compact('tcount','acount','pcount'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
     public function pregistration(Request $request)
    {

            if ($request->ajax()) {

                $data = DB::table('pre_regs')->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }elseif (Str::contains(Str::lower($row['position']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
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

            return view('profiles.preg');
        
    }
    public function generateCodes()
    {
        $profiles = Profile::all();

        foreach ($profiles as $profile) {
            $profile->profile_code = Str::random(8);
            $profile->save();
        }

        return "Codes generated for all profiles.";
    }

    public function save_details (Request $request){
        $new = Profile::find($request->id);
        $new->firstname = $request->firstname;
        $new->lastname = $request->lastname;
        $new->type = $request->type;
        $new->save();

        // Profile::update([
        //     'firstname' => $request->firstname,
        //     'lastname' => $request->lastname,
        //     'type' => $request->type,
        // ]);

        return response()->json([
            "message" => "profile updated successfully"
        ]);
    }

    public function showBadges($id) {
        // get the current user
        $profile = Profile::find($id);

        // get previous user id
        $previous = Profile::where('id', '<', $profile->id)->max('id');

        // get next user id
        $next = Profile::where('id', '>', $profile->id)->min('id');
        dd($next);
        return view::make('profiles.badge')->with('previous', $previous)->with('next', $next);

        // return view('profiles.badge', compact('profiles'));
    }
}

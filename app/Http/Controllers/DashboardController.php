<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Auth;
use DB;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Request;
use Session;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
        $count = DB::table('profiles')->where('approval', '=', 1)->where('project_id', '=', session('project_id'))->count('id');
        $napcount = DB::table('temp_profiles')->where('project_id', '=', session('project_id'))->count('id');
        $trcount = Profile::onlyTrashed()->where('project_id', '=', session('project_id'))->count();
        $ucount = DB::table('users')->count('id');
        $bcount = DB::table('badge_to_profiles')->where('project_id', '=', session('project_id'))->count('id');
        $acount = DB::table('attendances')->where('project_id', '=', session('project_id'))->count('id');
        $scount = DB::table('sponsors')->where('trash', '=',1)
            // ->where('project_id', '=', session('project_id'))
            ->count('id');
        // $bkcount = DB::table('bookings')->count('id');

        $staff = DB::table('profiles')->where('type', '=', 'STAFF')->where('project_id', '=', session('project_id'))->count('id');
        $attendee = DB::table('profiles') ->where('type', '=', 'ATTENDEE') ->where('project_id', '=', session('project_id')) ->count('id');
        $exhibitor = DB::table('profiles') ->where('type', '=', 'EXHIBITOR') ->where('project_id', '=', session('project_id')) ->count('id');
        $speaker = DB::table('profiles') ->where('type', '=', 'SPEAKER') ->where('project_id', '=', session('project_id')) ->count('id');
        $vip = DB::table('profiles') ->where('type', '=', 'VIP')->where('project_id', '=', session('project_id')) ->count('id');
        $delegate = DB::table('profiles') ->where('type', '=', 'DELEGATE') ->where('project_id', '=', session('project_id')) ->count('id');
        $media = DB::table('profiles') ->where('type', '=', 'MEDIA') ->where('project_id', '=', session('project_id')) ->count('id');
        $visitor = DB::table('profiles') ->where('type', '=', 'VISITOR') ->where('project_id', '=', session('project_id')) ->count('id');
        $guest = DB::table('profiles') ->where('type', '=', 'GUEST') ->where('project_id', '=', session('project_id')) ->count('id');
        $loc = DB::table('profiles') ->where('type', '=', 'LOC') ->where('project_id', '=', session('project_id')) ->count('id');
        $support = DB::table('profiles') ->where('type', '=', 'SUPPORT') ->where('project_id', '=', session('project_id')) ->count('id');

        // dd($profile_count);

        $projects = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();
        // dd($projects);
        return view('dashboard.index')
            ->with('count', $count)
            ->with('napcount', $napcount)
            ->with('trcount', $trcount)
            ->with('acount', $acount)
            ->with('bcount', $bcount)
            ->with('ucount', $ucount)
            ->with('scount', $scount)

            ->with('attendee', $attendee)
            ->with('exhibitor', $exhibitor)
            ->with('speaker', $speaker)
            ->with('vip', $vip)
            ->with('delegate', $delegate)
            ->with('media', $media)
            ->with('visitor', $visitor)
            ->with('guest', $guest)
            ->with('loc', $loc)
            ->with('support', $support)
            ->with('staff', $staff)
            ->with('projects', $projects);
    }else{
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function staff()
    {
        if (Auth::check()) {
            $count = DB::table('profiles')->where('approval', '=', 1)->count('id');
            $napcount = DB::table('profiles')->where('approval', '=', 0)->count('id');
            $trcount = Profile::onlyTrashed()->count();
            $ucount = DB::table('users')->count('id');
            $bcount = DB::table('badge_to_profiles')->count('id');
            $acount = DB::table('attendances')->count('id');
            $scount = DB::table('sponsors')
            ->where('trash', '=', 1)
            ->where('project_id', '=', session('project_id'))
            ->count('id');

            return view('dashboard.staff')
            ->with('count', $count)
                ->with('napcount', $napcount)
                ->with('trcount', $trcount)
                ->with('acount', $acount)
                ->with('bcount', $bcount)
                ->with('ucount', $ucount)
                ->with('scount', $scount);
            // ->with('bkcount', $bkcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function speaker()
    {
        if (Auth::check()) {
            $count = DB::table('profiles')->where('approval', '=', 1)->where('type', '=', 'SPEAKER')->where('project_id', '=', session('project_id'))->count('id');
            $napcount = DB::table('profiles')->where('approval', '=', 0)->where('type', '=', 'SPEAKER')->where('project_id', '=', session('project_id'))->count('id');
            // $trcount = Profile::onlyTrashed()->count();
            // $ucount = DB::table('users')->count('id');
            // $bcount = DB::table('badge_to_profiles')->count('id');
            // $acount = DB::table('attendances')->where('type', '=', 'SPEAKER')->count('id');
            // $scount = DB::table('sponsors')
            // ->where('trash', '=', 1)
            // ->count('id');
            // $bkcount = DB::table('bookings')->count('id');

            return view('dashboard.speaker')
            ->with('count', $count)
            ->with('napcount', $napcount);
                // ->with('trcount', $trcount)
                // ->with('acount', $acount)
                // ->with('bcount', $bcount)
                // ->with('ucount', $ucount)
                // ->with('scount', $scount);
            // ->with('bkcount', $bkcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function media()
    {
        if (Auth::check()) {
            $count = DB::table('profiles')->where('approval', '=', 1)->where('type', '=', 'MEDIA')->where('project_id', '=', session('project_id'))->count('id');
            $napcount = DB::table('profiles')->where('approval', '=', 0)->where('type', '=', 'MEDIA')->where('project_id', '=', session('project_id'))->count('id');
            // $trcount = Profile::onlyTrashed()->count();
            // $ucount = DB::table('users')->count('id');
            // $bcount = DB::table('badge_to_profiles')->count('id');
            // $acount = DB::table('attendances')->where('type', '=', 'SPEAKER')->count('id');
            // $scount = DB::table('sponsors')
            // ->where('trash', '=', 1)
            // ->count('id');
            // $bkcount = DB::table('bookings')->count('id');

            return view('dashboard.media')
            ->with('count', $count)
            ->with('napcount', $napcount);
                // ->with('trcount', $trcount)
                // ->with('acount', $acount)
                // ->with('bcount', $bcount)
                // ->with('ucount', $ucount)
                // ->with('scount', $scount);
            // ->with('bkcount', $bkcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function sales()
    {
        if (Auth::check()) {
        $count = DB::table('profiles')->where('approval', '=', 1)->count('id');
        $napcount = DB::table('profiles')->where('approval', '=', 0)->count('id');
        $trcount = Profile::onlyTrashed()->count();
        $ucount = DB::table('users')->count('id');
        $bcount = DB::table('badge_to_profiles')->count('id');
        $acount = DB::table('attendances')->count('id');
        $scount = DB::table('sponsors')->count('id');
        // $bkcount = DB::table('bookings')->count('id');
        
        return view('dashboard.sales')
            ->with('count', $count)
            ->with('napcount', $napcount)
            ->with('trcount', $trcount)
            ->with('acount', $acount)
            ->with('bcount', $bcount)
            ->with('ucount', $ucount)
            ->with('scount', $scount);
            // ->with('bkcount', $bkcount);
        }else{
                // dd();
                return redirect()->action('HomeController@index');
        }
    }
    public function account()
    {
        if (Auth::check()) {
            $count = DB::table('profiles')->where('approval', '=', 1)->where('type', '=', 'MEDIA')->count('id');
            $napcount = DB::table('profiles')->where('approval', '=', 0)->where('type', '=', 'MEDIA')->count('id');
            $trcount = Profile::onlyTrashed()->count();
            $ucount = DB::table('users')->count('id');
            $bcount = DB::table('badge_to_profiles')->count('id');
            $scount = DB::table('sponsors')
            ->where('trash', '=', 1)
            ->count('id');
            $bkcount = DB::table('bookings')->count('id');

            return view('dashboard.account')
            ->with('count', $count)
            ->with('napcount', $napcount)
            ->with('trcount', $trcount)
            ->with('bcount', $bcount)
            ->with('ucount', $ucount)
            ->with('scount', $scount)
            ->with('bkcount', $bkcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function floor()
    {
        if (Auth::check()) {
            $count = DB::table('profiles')->where('approval', '=', 1)->where('type', '=', 'MEDIA')->count('id');
            $napcount = DB::table('profiles')->where('approval', '=', 0)->where('type', '=', 'MEDIA')->count('id');
            // $trcount = Profile::onlyTrashed()->count();
            // $ucount = DB::table('users')->count('id');
            // $bcount = DB::table('badge_to_profiles')->count('id');
            // $acount = DB::table('attendances')->where('type', '=', 'SPEAKER')->count('id');
            // $scount = DB::table('sponsors')
            // ->where('trash', '=', 1)
            // ->count('id');
            // $bkcount = DB::table('bookings')->count('id');

            return view('dashboard.floor')
            ->with('count', $count)
            ->with('napcount', $napcount);
                // ->with('trcount', $trcount)
                // ->with('acount', $acount)
                // ->with('bcount', $bcount)
                // ->with('ucount', $ucount)
                // ->with('scount', $scount);
            // ->with('bkcount', $bkcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    public function preindex()
    {
        if (Auth::check()) {
            
            $projects = Project::latest()->get();
            return view('project', compact('projects'));
        } else {
            return redirect()->action('HomeController@preindex');
        }
    }
    
    public function realtimeAjax(Request $request)
    {
        if (Auth::check()) {
            
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)->latest()->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }
            
            $search = $request->input('query');
          	
          	$staff = DB::table('profiles')
            ->where('type', $search)
            ->whereDate('created_at', '=', Carbon::today())
            ->distinct()
            ->count('id');
          
            return $staff;
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    
    
    public function realtimeAttendance(Request $request)
    {
        if (Auth::check()) {
            
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)->latest()->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }
            
            $search = $request->input('query');
            $staffA = DB::table('attendances')->where('type', '=', $search)->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
              ->whereDate('attendances.created_at', '=', Carbon::today())
              ->distinct()
              ->count('attendances.id');
            
            return $staffA;
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    
    public function realtime(Request $request)
    {
        if (Auth::check()) {
            
            if ($request->ajax()) {

                $data = Profile::where('approval', '=', 1)->latest()->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }
            
            $staff = DB::table('profiles')->where('type', '=', 'STAFF')->where('project_id', '=', session('project_id'))->count('id');
            $attendee = DB::table('profiles')->where('type', '=', 'ATTENDEE')->where('project_id', '=', session('project_id'))->count('id');
            $exhibitor = DB::table('profiles')->where('type', '=', 'EXHIBITOR')->where('project_id', '=', session('project_id'))->count('id');
            $speaker = DB::table('profiles')->where('type', '=', 'SPEAKER')->where('project_id', '=', session('project_id'))->count('id');
            $vip = DB::table('profiles')->where('type', '=', 'VIP')->where('project_id', '=', session('project_id'))->count('id');
            $delegate = DB::table('profiles')->where('type', '=', 'DELEGATE')->where('project_id', '=', session('project_id'))->count('id');
            $media = DB::table('profiles')->where('type', '=', 'MEDIA')->where('project_id', '=', session('project_id'))->count('id');
            $visitor = DB::table('profiles')->where('type', '=', 'VISITOR')->where('project_id', '=', session('project_id'))->count('id');
            $guest = DB::table('profiles')->where('type', '=', 'GUEST')->where('project_id', '=', session('project_id'))->count('id');
            $loc = DB::table('profiles')->where('type', '=', 'LOC')->where('project_id', '=', session('project_id'))->count('id');
            $support = DB::table('profiles')->where('type', '=', 'SUPPORT')->where('project_id', '=', session('project_id'))->count('id');
            
            
            
            
            
            $staffA = DB::table('attendances')->where('type', '=', 'STAFF')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $attendeeA = DB::table('attendances')->where('type', '=', 'ATTENDEE')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $exhibitorA = DB::table('attendances')->where('type', '=', 'EXHIBITOR')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $speakerA = DB::table('attendances')->where('type', '=', 'SPEAKER')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $vipA = DB::table('attendances')->where('type', '=', 'VIP')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $delegateA = DB::table('attendances')->where('type', '=', 'DELEGATE')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $mediaA = DB::table('attendances')->where('type', '=', 'MEDIA')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $visitorA = DB::table('attendances')->where('type', '=', 'VISITOR')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $guestA = DB::table('attendances')->where('type', '=', 'GUEST')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $locA = DB::table('attendances')->where('type', '=', 'LOC')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            $supportA = DB::table('attendances')->where('type', '=', 'SUPPORT')->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')->count('attendances.id');
            
            

            $attnd_log = DB::table('activitylogs')
            ->join('users', 'activitylogs.user_id', '=', 'users.id')
            ->select('activity', 'name', 'activitylogs.created_at')
            ->latest()->take(10)
            ->get();
            
            
             $data = DB::table('attendances')
            ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
            ->select('profiles.id as id', 'profiles.firstname',  'profiles.lastname',  'profiles.title',
            'profiles.type', 'profiles.organisation', 'attendances.created_at as created_at',
            'profiles.email', 'attendances.status as status')
            ->latest()->take(10)->get();

            // dd($data);
            return view('dashboard.realtime')
                ->with('attendeeA', $attendeeA)
                ->with('exhibitorA', $exhibitorA)
                ->with('speakerA', $speakerA)
                ->with('vipA', $vipA)
                ->with('delegateA', $delegateA)
                ->with('mediaA', $mediaA)
                ->with('visitorA', $visitorA)
                ->with('guestA', $guestA)
                ->with('locA', $locA)
                ->with('supportA', $supportA)
                ->with('staffA', $staffA)
                ->with('attendee', $attendee)
                ->with('exhibitor', $exhibitor)
                ->with('speaker', $speaker)
                ->with('vip', $vip)
                ->with('delegate', $delegate)
                ->with('media', $media)
                ->with('visitor', $visitor)
                ->with('guest', $guest)
                ->with('loc', $loc)
                ->with('support', $support)
                ->with('staff', $staff)
                ->with('data', $data)
                ->with('attnds', $attnd_log);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    
    
    public function realTimeAjaxTable(Request $request)
    {
        if (Auth::check()) {
            
             $data = DB::table('attendances')
            ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
            ->select('profiles.id as id', 'profiles.firstname',  'profiles.lastname',  'profiles.title',
            'profiles.type', 'profiles.organisation', 'attendances.created_at as created_at',
            'profiles.email', 'attendances.status as status')
            ->latest()->take(10)->get();

            // dd($data);
            return $data;
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $project = $request->input('project_id');
        session(['project_id' =>  $project]);

        
        return redirect()->action('DashboardController@index');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Dashboard  $dashboard
     * @return \Illuminate\Http\Response
     */
    public function show(Dashboard $dashboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Dashboard  $dashboard
     * @return \Illuminate\Http\Response
     */
    public function edit(Dashboard $dashboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Dashboard  $dashboard
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dashboard $dashboard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Dashboard  $dashboard
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dashboard $dashboard)
    {
        //
    }
}

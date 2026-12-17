<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use App\Models\Attendance;
use DB;
use Auth;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Str;
use Input;
use Excel;
use App\Http\Requests;
use PDF;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
      function __construct()
    {
        $this->middleware('permission:attendance-list|attendance-create|attendance-edit|attendance-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:attendance-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:attendance-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:attendance-general', ['only' => ['general']]);
        $this->middleware('permission:attendance-plenary', ['only' => ['general2']]);
        $this->middleware('permission:attendance-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        // if ($request->ajax()) {
        //     $data = DB::table('attendances')
        //     ->join('profiles', 'profiles.id', '=', 'attendances.id')
        //     ->get();

        //     return DataTables::of($data)
        //     ->addIndexColumn()
        //     ->make(true);


        // return Datatables::of($data)
        //     ->addIndexColumn()
        //     ->filter(function ($instance) use ($request) {
        //         if (!empty($request->get('email'))) {
        //             $instance->collection = $instance->collection->filter(function ($row) use ($request) {
        //                 return Str::contains($row['email'], $request->get('email')) ? true : false;
        //             });
        //         }

        //         if (!empty($request->get('search'))) {
        //             $instance->collection = $instance->collection->filter(function ($row) use ($request) {
        //                 if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
        //                     return true;
        //                 } else if (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
        //                     return true;
        //                 }

        //                 return false;
        //             });
        //         }
        //     })
        //     ->addColumn('action', function ($row) {

        //         $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

        //         return $btn;
        //     })
        //     ->rawColumns(['action'])
        //     ->make(true);
        // }

        // $data = DB::table('attendances')
        //     ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
        //     ->select('profiles.*')
        //     ->get();
        //     dd($data);

        $count = DB::table('attendances')->count('id');
        $general = DB::table('attendances')->where('status', '=', 1)->count('id');
        $plenary = DB::table('attendances')->where('status', '=', 2)->count('id');
        $hmspr = DB::table('attendances')->where('status', '=', 3)->count('id');
        if ($request->ajax()) {
            // $data = User::select('*');
            // $data = Attendance::select('*');
            $data = DB::table('attendances')
            ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
            ->select('profiles.id as id', 'profiles.firstname',  'profiles.lastname',  'profiles.title',
            'profiles.type', 'profiles.organisation', 'attendances.created_at as time',
            'profiles.email', 'attendances.status as status')
            // ->Where('email', '=', "%$search%")
            // ->latest()
            ;
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                if ($row->status == 1) {
                    return '<span class="badge badge-primary">GENERAL</span>';
                } elseif ($row->status == 2) {
                    return '<span class="badge badge-danger">PLENARY</span>';
                }else{
                    return '<span class="badge badge-system">HMSPR</span>';
                }
            })
            ->filter(function ($instance) use ($request) {
                if ($request->get('status') == '1' || $request->get('status') == '2' || $request->get('status') == '3') {
                    $instance->where('status', $request->get('status'));
                }
                if (!empty($request->get('search'))) {
                    $instance->where(function ($w) use ($request) {
                        $search = $request->get('search');
                        $w->orWhere('badge_to_profile_id', 'LIKE', "%$search%")
                        // ->orWhere('email', 'LIKE', "%$search%")
                        ;
                    });
                }
            })
            ->rawColumns(['status'])
            ->make(true);
        }

        
        return view('attendance.index')
        ->with('count',$count)
        ->with('general',$general)
        ->with('plenary',$plenary)
        ->with('hmspr',$hmspr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $profile = Profile::all();
        return view('attendance.create')
            ->with('profile', $profile);
    }

    public function general()
    {
        $profile = Profile::all();
        $mssg = '';
        return view('attendance.general')
        ->with('mssg', $mssg)
        ->with('profile', $profile);
    }
    public function general2()
    {
        $profile = Profile::all();
        $mssg ='';
        return view('attendance.plenary')
        ->with('mssg', $mssg)
        ->with('profile', $profile);
    }

    public function type()
    {
        $profile = Profile::all();
        $mssg = '';
        return view('attendance.type')
        ->with('mssg', $mssg)
        ->with('profile', $profile);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if (Auth::check()) {
                $search = $request->input('search');
                $status = $request->input('status');
                // dd($status);

                if (Profile::where('id', '=', $search)->exists() AND $status == 1) {
                    $pd = new Attendance();
                    $pd->badge_to_profile_id = $search;
                    $pd->status =  $request->input('status');
                    $pd->create_user_id = Auth::user()->id;
                    $pd->save();
    
    
                    $profile = Profile::all();
                    $result = DB::table('profiles')->where('id', '=',  $search)->get();
                    return view('attendance.general', compact('profile','result'));
                    // return redirect()->action('AttendanceController@general', compact('profile', 'result'));
                }
                elseif ((Profile::where('id', '=', $search)->exists())  AND ($status ==2)){
                    $type1 = DB::table('profiles')
                    ->where('id', '=', $search)
                    ->get();

                    $type = strtoupper($type1[0]->type);
                    // dd($type);
                    if($type == 'DELEGATE' OR $type == 'VIP' OR $type == 'STAFF' OR $type == 'LOC' 
                    OR $type == 'SPEAKER' OR $type == 'BREVITY ANDERSON' OR $type == 'I AM MEDIA'){
                        $pd = new Attendance();
                        $pd->badge_to_profile_id = $search;
                        $pd->status =  $request->input('status');
                        $pd->create_user_id = Auth::user()->id;
                        $pd->save();
                        $profile = Profile::all();
                        $result = DB::table('profiles')
                        ->where('id', '=',  $search)
                        ->get();
                        return view('attendance.plenary', compact('profile', 'result'));
                    }
                    else{
                        $profile = Profile::all();
                        $mssg =  '<div class="alert media fade in alert-danger">
                         <p><strong>No Record Found  </strong></p>
                        </div>';
                        return view('attendance.plenary', compact('profile', 'mssg'));
                    }
                }
                else{
                    if ($status == 1) {
                        $profile = Profile::all();
    
                      $mssg =  '<div class="alert media fade in alert-danger">
                         <p><strong>No Record Found</strong></p>
                        </div>';
                        return view('attendance.general', compact('profile','mssg'));
                        // return redirect()->action('AttendanceController@general', compact('profile', 'result'));
                    } else {
                        $profile = Profile::all();
                        $mssg =  '<div class="alert media fade in alert-danger">
                         <p><strong>No Record Found  </strong></p>
                        </div>';
                        return view('attendance.plenary', compact('profile','mssg'));
                    }
                }


        // $pd = new Attendance();
        // $pd->badge_to_profile_id = $search;
        // $pd->status =  $request->input('status');
        // $pd->create_user_id = Auth::user()->id;
        // $pd->save();


        // $profile = Profile::all();
        // $users = DB::table('profiles')
        // ->where('id', '=',  $search)
        // ->get();
        // // die($users);
        // $status =  $request->input('status');
        // if($status == 1){
        //     return view('attendance.general')
        //     ->with('profile', $profile)
        //     ->with('result', $users);

        // }else{
        //     return view('attendance.plenary')
        //     ->with('profile', $profile)
        //     ->with('result', $users);
        // }
        } else {
            return redirect()->action('HomeController@index');
        }
        
    }
    
    public function storeajax(Request $request) {

        if (Auth::check()) {
            
            $search = $request->input('query');
            $output = "";
            $status = 1;
            
            $result = DB::table('profiles')->where('id', '=',  $search)->select('profiles.firstname','profiles.lastname','profiles.title')->get();
        
            if ($result->isEmpty()) {
                $output = "invalid";
                return $output;
            }else{
                $output = "valid";
                $pd = new Attendance();
                        $pd->badge_to_profile_id = $search;
                        $pd->status =  $status;
                        $pd->create_user_id = Auth::user()->id;
                        $pd->save();
                return json_encode($result);
            }
        } else {
            return redirect()->action('HomeController@index');
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function destroy(Attendance $attendance)
    {
        //
    }

    public function hmspr(Attendance $attendance)
    {
//         DB::table('profiles')
//   ->update(['type' => DB::raw('UPPER(`type`)')]);
   
//   dd('');
        $timestemp = "2023-4-20";
        $day = Carbon::createFromFormat('Y-m-d', $timestemp);
        // $data1 = DB::table('attendances')
        // ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
        // ->select(
        //     'profiles.id as id',
        //     'profiles.type',
        //     'attendances.created_at as time',
        //     'attendances.status as status'
        // )->where('status', '=', 1)
        // ->whereDate('attendances.created_at', '=', $day)
        // ->get();
        
        $data1 = DB::table('profiles')
        // ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
        ->select(
            'profiles.id as id',
            'profiles.type'
        )
        ->where('badge_count', '>', 1)
        // ->whereDate('attendances.created_at', '=', $day)
        ->groupBy('profiles.id', 'profiles.type')
        ->get();
        

        // dd($data1);
    

        $count = count($data1);
        
        $data = $data1 ->groupBy('type')->map->count();
        
        
        // define('CURRENT_DATE', '2023-04-17');
        // $day = Carbon::createFromFormat('Y-m-d', CURRENT_DATE);
        
        // $data1 = DB::table('attendances')
        //     ->leftjoin('profiles', 'profiles.id', '=', 'attendances.badge_to_profile_id')
        //     ->select(
        //         'profiles.id as id',
        //         'profiles.type',
        //         'attendances.created_at as time',
        //         'attendances.status as status'
        //     )
        //     ->where('status', '=', 1)
        //     ->whereDate('attendances.created_at', '=', $day)
        //     ->with('profiles')
        //     ->get();
        
        // $data = $data1->groupBy('type')->pluck('id')->map->count();
        // $count = $data->sum();
        
        
        
        // dd($count);
        
        
        
        return view('attendance.hmspr')
        ->with('count', $count)
        ->with('data', $data)
        ;
    }
    public function pdfview(Request $request)
    {

        // $timestemp = "2021-6-10";
        // $day = Carbon::createFromFormat('Y-m-d', $timestemp);
        // $data1 = DB::table('profiles')->get();
        // $count = count($data1);

        // $datax = $data1->groupBy('type')->map->count();
        // $saww = $datax->flip();
        // $saww2 = $saww->sortKeysDESC();
        

        // view()->share('data', $saww2);


        // if ($request->has('download')) {
        //     $pdf = PDF::loadView('attendance.pdf', ['count' => $count]);
        //     return $pdf->download('nips_2021_attendance_2021-6-10.pdf');
        // }


        // return view('attendance.pdf')->with('count', $count);
        
        $timestemp = "2021-6-10";
        $day = Carbon::createFromFormat('Y-m-d', $timestemp);
        $data1 = DB::table('profiles')->get();
        $count = $data1->count();
        
        
        dd($count);
        
        $datax = $data1->countBy('type')->sortDesc();
        
        if ($request->has('download')) {
            $pdf = PDF::loadView('attendance.pdf', ['count' => $count]);
            return $pdf->download('nips_2021_attendance_2021-6-10.pdf');
        }
        
        return view('attendance.pdf', compact('count'));
    }
    
}

<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Badge_to_profile;
use DB;
use Auth;
use Illuminate\Http\Request;
use DataTables;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BadgeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        $this->middleware('permission:badge-activity', ['only' => ['index']]);
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                $data = DB::table('badge_to_profiles')
                ->join('profiles', 'profiles.id', '=', 'badge_to_profiles.profile_id')
                ->join('users', 'users.id', '=', 'badge_to_profiles.user_id');


                // $data = Activitylog::latest()->get();
                return DataTables::of($data)
                    // ->addIndexColumn()
                    ->make(true);
            }

            return view('badge.printactivity');
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
//    public function activity()
//     {
//         $i = 1;
//         $profile = DB::table('badge_to_profiles')
//         ->join('profiles', 'profiles.id', '=', 'badge_to_profiles.profile_id')
//         ->join('users', 'users.id', '=', 'badge_to_profiles.user_id')
//         ->get();
//          // $profile = Badge_to_profile::all();
//         return view('badge.printactivity')
//         ->with('profile',$profile)
//         ->with('i',$i)
//         ;
//     }
     public function create()
    {
        
        // return view('badge.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $gen_str = 1;
        $qrcode = QrCode::size(500)
            ->format('png')
            ->generate($gen_str, storage_path('app/public/qrcodes/' . ('emperor' . '.png')));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Badge  $badge
     * @return \Illuminate\Http\Response
     */
    public function show(Badge $badge)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Badge  $badge
     * @return \Illuminate\Http\Response
     */
    public function edit(Badge $badge)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Badge  $badge
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Badge $badge)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Badge  $badge
     * @return \Illuminate\Http\Response
     */
    public function destroy(Badge $badge)
    {
        //
    }
}

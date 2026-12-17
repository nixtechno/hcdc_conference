<?php

namespace App\Http\Controllers;

use App\Models\Activitylog;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Auth;

class ActivitylogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    //  function __construct()
    // {
    //     $this->middleware('permission:activity-log', ['only' => ['index']]);
    // }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
            $data = DB::table('activitylogs')
            ->join('users', 'activitylogs.user_id', '=', 'users.id')
            ->select('activitylogs.*','users.name','activitylogs.created_at as time' );

            
                // $data = Activitylog::latest()->get();
                return DataTables::of($data)
                    // ->addIndexColumn()
                    ->make(true);
            }

            return view('activity.index');

    }
        else{
            // dd();
            return redirect()->action('HomeController@index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Activitylog  $activitylog
     * @return \Illuminate\Http\Response
     */
    public function show(Activitylog $activitylog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Activitylog  $activitylog
     * @return \Illuminate\Http\Response
     */
    public function edit(Activitylog $activitylog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Activitylog  $activitylog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Activitylog $activitylog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Activitylog  $activitylog
     * @return \Illuminate\Http\Response
     */
    public function destroy(Activitylog $activitylog)
    {
        //
    }
}

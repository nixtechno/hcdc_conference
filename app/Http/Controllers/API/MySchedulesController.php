<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MySchedules;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use DB;

class MySchedulesController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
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
        
        $input = $request->all();
        
        $chat = MySchedules::create($input);
        
        return $this->sendResponse($chat->toArray(), 'Schedule Created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data =   DB::table('my_events')->where('profile_id',$id)->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'My Events retrieved successfully.');
        }
    }
    
    public function myschedules($id)
    {
        $data =   DB::table('my_schedules')->where('creator_id',$id)->select('my_schedules.schedule_id as schedule_id',
        'my_schedules.title as title','my_schedules.description as description','my_schedules.date as date_event','my_schedules.time as time_notify')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'My Schedules retrieved successfully.');
        }
    }
    
    
    public function showAgenda($id)
    {
        $data =   DB::table('agendas')->where('event_id',$id)->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Event Agendas retrieved successfully.');
        }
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $action = MySchedules::where('schedule_id',$id)->delete();
        
        if($action == 1){
            return $this->sendResponse($action, 'Schedule Deleted successfully.');
        }else{
            return $this->sendResponse($action, 'empty');
        }
    }
}

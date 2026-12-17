<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use App\Models\Profile;
use DB;

class ProfileController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('profiles')->get();
        return $this->sendResponse($data->toArray(), 'Profiles retrieved successfully.');
    }
    
    public function singleProfile($id){
        $data =   DB::table('profiles')->where('profiles.id',$id)->leftJoin('push_notifications','profiles.id','=','push_notifications.user_id')->
        leftJoin('files','profiles.id','=','files.user_id')
        ->select('profiles.*','push_notifications.expo_token','files.path as img_path','files.name as img_name')->get();
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Single profile retrieved successfully.');
        }
    }
    
    public function searchchatprofiles($search,$type){
        $data =   DB::table('profiles')->where('firstname', 'LIKE', "%{$search}%")->orWhere('lastname', 'LIKE', "%{$search}%")->where('type', 'LIKE', "%{$type}%")->
        leftJoin('files','profiles.id','=','files.user_id')
        ->select('profiles.*','files.name as img_name','profiles.id as chat_id')->get();
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Searched profile found successfully.');
        }
    }
    
    public function searchprofiles($search){
        $data =   $data =   DB::table('profiles')->where('firstname', 'LIKE', "%{$search}%")->orWhere('lastname', 'LIKE', "%{$search}%")->
        leftJoin('files','profiles.id','=','files.user_id')
        ->select('profiles.title as title','profiles.id as chat_id','profiles.firstname as firstname','profiles.lastname as lastname','profiles.organisation as organisation',
        'profiles.position as position','profiles.contactnumber as contactnumber',
        'profiles.bio as bio','profiles.created_at as created_at','files.name as img_name','profiles.privacy as privacy',
        'profiles.email as email','profiles.type as account_type')
        ->groupBy('firstname')->get();
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Search profiles retrieved successfully.');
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        $sample = Profile::find($id);
        $sample->update($request->all());
        
        return $this->sendResponse($sample->toArray(), 'Single profile update successfully.');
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
}

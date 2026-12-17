<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\AppController as AppController;
use App\Models\MyContacts;
use Illuminate\Http\Request;

use DB;

class MyContactsController extends AppController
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
    public function store(Request $request){
        
        $input = $request->all();
        
        // $checkId = DB::table('my_contacts')
        // ->where([
        //     ['contact_id',$input['contact_id']],
        //     ['profile_id',$input['profile_id']]
        //     ])->get();
            
        $checkId = MyContacts::where([
            ['contact_id', '=', $input['contact_id']],
            ['profile_id', '=', $input['profile_id']]
        ])->first();
        
        if ($checkId === null) {
            $chat = MyContacts::create($input);
            return $this->sendResponse($chat->toArray(), 'Profile Added To Contacts successfully.');
        }else{
            return $this->sendResponse($checkId->toArray(), 'exists');
        }
    }
    
    
    public function myContacts($id){
        $data =   DB::table('my_contacts')->where('profile_id',$id)
        ->leftJoin('profiles', 'my_contacts.contact_id','=','profiles.id')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'My Contacts retrieved successfully.');
        }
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
        $action = MyContacts::where('contact_id',$id)->delete();
        
        if($action == 1){
            return $this->sendResponse($action, 'Contact Deleted successfully.');
        }else{
            return $this->sendResponse($action, 'empty');
        }
    }
}

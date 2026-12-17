<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller ;
use App\Http\Controllers\API\AppController as AppController;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use DB;

class ChatController extends AppController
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
    
    public function singleprofilechat($type){
        $data =   DB::table('profiles')->where('type',$type)
        ->leftJoin('chat_messages','profiles.id','=','chat_messages.reciever_id')
        ->leftJoin('files','profiles.id','=','files.user_id')
        ->select('profiles.title as title','profiles.id as chat_id','profiles.firstname as firstname','profiles.lastname as lastname','profiles.organisation as organisation',
        'profiles.position as position','profiles.contactnumber as contactnumber',
        'profiles.bio as bio','profiles.created_at as created_at','files.name as img_name','profiles.privacy as privacy',
        'profiles.email as email','profiles.type as account_type','chat_messages.message')
        ->groupBy('firstname')->get();
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Single Profile chat retrieved successfully.');
        }
    }
    
    public function singleChats($id,$send){
        $data =   DB::table('chat_messages')->where([
            ['reciever_id',$id],
            ['sender_id',$send]
        ])->orWhere([
            ['sender_id',$id],
            ['reciever_id',$send]
        ])->groupBy('id')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Chat Messages retrieved successfully.');
        }
    }
    
    
    public function myChats($id){
        $data = DB::table('chat_messages')->where('sender_id',$id)
        ->leftJoin('profiles','chat_messages.reciever_id','=','profiles.id')
        ->select('reciever_id','profiles.lastname','profiles.firstname','chat_messages.message as last_message','chat_messages.created_at as time')
        ->orderBy('chat_messages.id','desc')->groupBy('chat_messages.reciever_id')
        ->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Chat Messages retrieved successfully.');
        }
    }
    
    public function allSpeakers(){
        $data = DB::table('profiles')->where('type','SPEAKER')->orderBy('firstname')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Speakers retrieved successfully.');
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
        $input = $request->all();
        
        $chat = ChatMessage::create($input);
        
        return $this->sendResponse($chat->toArray(), 'Chat Added successfully.');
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
        $action = ChatMessage::where('id',$id)->delete();
        
        if($action == 1){
            return $this->sendResponse($action, 'Chat Deleted successfully.');
        }else{
            return $this->sendResponse($action, 'empty');
        }
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PushNotifications;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DB;

class NotificationsController extends AppController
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
    
    public function showview(){
        $samps = DB::table('notifications')->get();
        return view('appview.notifications')->with('notes',$samps);
    }
    
    public function sendPushNotification(Request $request){
        
        $result = DB::select('select * from push_notifications');
        
        $result = array_map(function ($value) {
            return (array)$value;
        }, $result);
        $recipients = [];
        
        foreach($result as $resy){ 
            $recipients[] = $resy['expo_token'];
        };
        
        
        $title = $request->app_title;
        $body = $request->app_desc;
        
        $response = Http::post("https://exp.host/--/api/v2/push/send", [
            "to" => $recipients ,
            "title"=>$title,
            "body"=> $body
        ])->json();
        
        $date = date("Y-m-d H:i:s");
        
        DB::table('notifications')->insert([
            'title' => $request->input('app_title'),
            'description' => $request->input('app_desc'),
            'created_at'=>$date,
            'updated_at' => $date
        ]);
        return redirect()->back();
    }
    
    // public function notifyUser(Request $request){
 
    //   $user = User::where('id', $request->id)->first();
     
    //   $notification_id = $user->notification_id;
    //   $title = "Greeting Notification";
    //   $message = "Have good day!";
    //   $id = $user->id;
    //   $type = "basic";
     
    //   $res = send_notification_FCM($notification_id, $title, $message, $id,$type);
     
    //   if($res == 1){
     
    //       // success code
     
    //   }else{
     
    //      // fail code
    //   }
    
    public function pushedNotification() {
        $data =   DB::table('notifications')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Pushed Notifications successfully.');
        }
    }
        
     
    // }
    public function store(Request $request)
    {
        $input = $request->all();
        
        $checkId = PushNotifications::where([
            ['user_id', '=', $input['user_id']],
            ['expo_token', '=', $input['expo_token']]
        ])->first();
        
        if($checkId === null){
            $chat = PushNotifications::create($input);
        
            return $this->sendResponse($chat->toArray(), 'Token Stored Successfully.');
        }else{
            $chat = null;
        
            return $this->sendResponse($chat, 'Already Stored');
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
        //
    }
}

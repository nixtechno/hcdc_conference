<?php

namespace App\Http\Controllers;

use App\Models\Speakers;
use Illuminate\Http\Request;
use App\Http\Controllers\API\AppController as AppController;
use DB;

class SpeakersController extends AppController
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    public function showview()
    {
        $exhibit = DB::table('speakers')->get();
        $exhibit2 = DB::table('events')->select('id','title','description')->get();
        
        return view('appview.speakers')->with('speakers',$exhibit)->with('events',$exhibit2);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $date = date('Y-m-d H:i:s');
        $dat = date('Y-m-d');
        
        function randomPassword(){
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array();
            $alphaLength = strlen($alphabet) - 1;
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        
        $track = randomPassword();
        
        if($request->file('file_speaker') !== null){
            $request->validate([
                'file_speaker' => 'required|mimes:jpg,jpeg,png|max:1024',
            ]);
            
            $file = $request->file_speaker;
            $extension = 'app_speak_'.$track.'.'.$file->extension();
            $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/appupload/', $extension);
            $size = $file->getSize();
            
            DB::table('speakers')->insert([
                'speaker_name' => $request->input('name_speaker'),
                'speaker_img'=> $extension,
                'speaker_company' => $request->input('company'),
                'speaker_event' => $request->input('eventspeaker'),
                'created_at'=>$date,
                'updated_at' => $date
            ]);
            
        }
        
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Speakers  $speakers
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exhibit = DB::table('speakers')->where('id',$id)->get();
        $exhibit2 = DB::table('events')->select('id','title','description')->get();
        return view('appview.editspeaker')->with('speaker',$exhibit)->with('events',$exhibit2);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Speakers  $speakers
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $exhibit = DB::table('speakers')->where('id',$id)->get();
        return view('appview.editspeaker')->with('speaker',$exhibit);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Speakers  $speakers
     * @return \Illuminate\Http\Response
     */
    public function updateSpeaker(Request $request)
    {
        $id = $request->input('speaker_id');
        
        $update = DB::table('speakers') ->where('id', $id)->update([
            'speaker_name' => $request->input('speaker_name'),
            'speaker_company' => $request->input('speaker_title'),
            'speaker_event' => $request->input('eventspeaker')
        ]);
        
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Speakers  $speakers
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('speakers')->where('id', $id)->delete();
        return redirect()->back();
    }
}

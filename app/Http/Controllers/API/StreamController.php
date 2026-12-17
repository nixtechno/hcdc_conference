<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\API\AppController as AppController;
use DB;

class StreamController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('streams')->orderBy('id','DESC')->get();
        return $this->sendResponse($data->toArray(), 'Streams retrieved successfully.');
    }

    public function showview() {
        $exhibit = DB::table('streams')->get();
        return view('appview.streams')->with('allstreams',$exhibit);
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
        
        DB::table('streams')->insert([
            'video_id' => $request->input('stream_link'),
            'title'=> $request->input('stream_title'),
            'status'=>$request->input('stream_status'),
            'created_at'=>$date,
            'updated_at' => $date
        ]);
        
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exhibit = DB::table('streams')->where('id', $id)->get();
        return view('appview.editstream')->with('streams',$exhibit);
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
    public function updateStream(Request $request)
    {
        
        
        $id = $request->input('stream_id');
        
        $update = DB::table('streams') ->where('id', $id)->update([
            'status' => $request->input('stream_status'),
            'title' => $request->input('video_title')
        ]);
        
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('streams')->where('id', $id)->delete();
        return redirect()->back();
    }
}

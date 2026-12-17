<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\API\AppController as AppController;
use DB;
class NewsController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('news')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'News retrieved successfully.');
        }
    }
    
    
    public function showview() {
        $exhibit = DB::table('news')->get();
        return view('appview.news')->with('news',$exhibit);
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
        
        if($request->file('file_news') !== null){
            $request->validate([
                'file_news' => 'required|mimes:jpg,jpeg,png|max:500',
            ]);
            
            $file = $request->file_news;
            $extension = 'app_news_'.$track.'.'.$file->extension();
            $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/appupload/', $extension);
            $size = $file->getSize();
            
            DB::table('news')->insert([
                'title' => $request->input('title'),
                'image'=> $extension,
                'description' => $request->input('description'),
                'date'=>$date,
                'created_at'=>$date,
                'updated_at' => $date
            ]);
            
        }
        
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
        $exhibit = DB::table('news')->where('id',$id)->get();
        return view('appview.editnews')->with('news',$exhibit);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request) {
        $id = $request->input('id');
        DB::table('news')->where('id',$id)->update(array(
            'title'=>$request->input('title'),
            'description' => $request->input('description')
        ));
        
        $exhibit3 = DB::table('news')->get();
        return view('appview.news')->with('news',$exhibit3);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $exhibit = DB::table('news')->where('id',$id)->delete();
        return redirect()->back();
    }
}

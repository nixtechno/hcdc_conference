<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\File;
use Validator;

class FileUploadController extends Controller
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
    
    public function upload(Request $request)
    {
 
       $validator = Validator::make($request->all(),[ 
              'file' => 'required|mimes:png,jpg,jpeg,gif|max:100',
        ]);   
 
        if($validator->fails()) {
            return response()->json([
                "success" => false,
                "message" => "too large",
                "file" => 'null'
            ]);                       
        }  
 
  
        if ($file = $request->file('file')) {
            // $destinationPath = '/home/niseadmin/public_html/king/appupload/'.str_random(8);
            
            // $filename = $post->image->getClientOriginalName();
            // $extension =$post->image->getClientOriginalExtension();
            
            // $uploadSuccess = Input::file('image')->move($destinationPath, $filename);
            
            $name = $file->getClientOriginalName();
            $path = $request->file('file')->move('/home/nigeriaenergysum/public_html/king/appupload/',$name);
            
 
            //store your file into directory and db
            // $save = new File();
            // $save->name = $name;
            // $save->path= $path;
            // $save->user_id= $request->user_id;
            // $save->save();
            
            File::updateOrCreate([
                    'user_id' => $request->user_id
                ],
                [
                    'user_id' => $request->user_id,
                    'name' => $name,
                    'path' => $path
                ]
            );

            return response()->json([
                "success" => true,
                "message" => "File successfully uploaded",
                "file" => $name
            ]);
  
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

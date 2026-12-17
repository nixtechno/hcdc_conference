<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AppSponsors;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use DB;

class AppSponsorsController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('app_sponsors')->get();
        return $this->sendResponse($data->toArray(), 'sponsors retrieved successfully.');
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
        $currentDateTime = now(); 
      
        function generateRandomString($length = 18)
        {
            return substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'), 0, $length);
        }

        $track = generateRandomString();

        if ($request->hasFile('file_sponsor')) {
            $request->validate([
                'file_sponsor' => 'required|mimes:jpg,jpeg,png|max:1024',
                'type_sponsor' => 'required|string|max:255',
            ]);

            $file = $request->file('file_sponsor');
            $filename = 'app_spons_' . $track . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('appupload/');
            $file->move($destinationPath, $filename);

            $path = 'appupload/' . $filename;

            DB::table('app_sponsors')->insert([
                'type_sponsor' => $request->input('type_sponsor'),
                'sponsor_img' => $path,
                'created_at' => $currentDateTime,
                'updated_at' => $currentDateTime
            ]);

            return redirect()->back()->with('success', 'Sponsor added successfully!');
        } else {
            return redirect()->back()->with('error', 'No file uploaded.');
        }
    }

    
    public function getAppSponsorsByType($type)
    {
        $data =   DB::table('app_sponsors')->where('type_sponsor',$type)->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'App Sponsors retrieved successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function show(AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function edit(AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
  
    public function destroy($id)
    {
        $sponsor = DB::table('app_sponsors')->where('id', $id)->first();

        if ($sponsor) {
            $filePath = public_path($sponsor->sponsor_img);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
          
            DB::table('app_sponsors')->where('id', $id)->delete();

            return redirect()->back()->with('success', 'Sponsor deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Sponsor not found.');
        }
    }

}

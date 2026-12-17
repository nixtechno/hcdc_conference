<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DB;
use Auth;
use DataTables;
use Session;
use App\Invoice;
use App\Profile;
class FileuploadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
      function __construct()
    {
        $this->middleware('permission:invoice-upload', ['only' => ['invoice']]);
        $this->middleware('permission:speakers', ['only' => ['speakers']]);
        $this->middleware('permission:media', ['only' => ['media']]);
    }
     
     public function fileUpload()
    {

    }
    public function index()
    {
       return view('frontend.upload');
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
     public function fileUploadPost(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:5048',
        ]);
        
        $checkcode = DB::table('temp_profiles')->where('tracking_code', $request->input('code'))->count();
      if($checkcode == 1){

        $id = $request->input('code');
        $fileName = $id.'.'.$request->file->extension();  
      //dd($fileName);
      $getlocation =  $request->file->move('/home/nigeriaenergysum/public_html/public/fileuploads/invoices/', $fileName);
      $size = $request->file('file')->getSize();
      $sendfiledetails = DB::table('images')->insert([
                    'title' => $fileName,
                     'path' => 'invoices',
                     'size' => number_format($size),
                        ]);
   
            return view('frontend.uploadsuccess')
            ->with('success','You have successfully upload file.')
            ->with('file',$fileName)
            ->with('id', $id);
            }
            return view('frontend.track_id')->with('success','Invalid Token ID.');
            
    }
     
    public function store(Request $request)
    {
    
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {  $id = 23;
               return view('frontend.upload')
               ->with(comapct('id'))
              ;
    }

public function invoice_verify(Request $request)
{
    //  dd();
     $request->validate([
            'g-recaptcha-response' => 'required',
        ]);
    
    

            $checkcode = DB::table('transaxtns')->where('tracking_code', $request->input('genCode'))
            ->where('project_id', 2)
                ->count('tracking_code');
                $id = $request->input('genCode');
                 if($request->input('trackreg') === "tracking")
    {

          

           if($checkcode >= 1)
           {
               
            $getdetails = DB::table('profiles')
         ->select('profiles.*', 'transaxtns.amount', 'transaxtns.paymentstatus', 'transaxtns.created_at', 'transaxtns.currency')
        ->join('transaxtns', 'transaxtns.tracking_code', '=', 'profiles.tracking_code')
        ->where('transaxtns.tracking_code', $request->input('genCode'))
        ->get();
        
       
                return view('frontend.confirmed_invoice')->with(compact('getdetails'));
           }
           
            $checkcode2 = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))
            ->where('project_id', 2)
                ->count('tracking_code');
                $id = $request->input('genCode');
                
        if($checkcode2 >= 1 )
        {
            $getdetails = DB::table('temp_profiles')
         ->select('temp_profiles.*', 'invoices.amount', 'invoices.status', 'invoices.created_at', 'invoices.currency')
        ->join('invoices', 'invoices.profile_id', '=', 'temp_profiles.id')
        ->where('invoices.tracking_code', $request->input('genCode'))
        ->get();
          return view('frontend.processing_invoice')
          ->with('id')
          ->with(compact('getdetails'));
        }
    }
    
            $checkcode2 = DB::table('temp_profiles')->where('tracking_code', $request->input('genCode'))
            ->where('project_id', 2)
                ->count('tracking_code');
                $id = $request->input('genCode');
    if($checkcode2 >= 1)
    
       if($request->input('uploadpayment') === "uploadpay")
       {
     return view('frontend.upload')
      ->with(compact('id'));  
       }
       
       
        if($request->input('uploadprofile') === "uploadcompany")
           {
                $checkcode2 = DB::table('profiles')->where('tracking_code', $request->input('genCode'))
            ->where('project_id', 2)
                ->count('tracking_code');
                $id = $request->input('genCode');
                
              
                if($checkcode2 >= 1){
               
               $idd = $request->input('genCode');
                return view('codes.confirm_exhibition')->with(compact('idd'));
                }
           }
           
           return back()
           ->with('success','Invalid Token.');
           
}

   

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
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
    
    public function invoice(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                $data = DB::table('images')
                ->where('path','=','invoices')
                ->get();
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('title'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('title')) ? true : false;
                            });
                        }
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['title']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['size']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                return false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }
        return view('upload.invoice');
        }
        else{
            return redirect()->action('HomeController@index');
        }
    }
    
    public function mediaup(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                $data = DB::table('images')
                ->where('path','=','speaker')
                ->get();
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('title'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('title')) ? true : false;
                            });
                        }
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['title']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['size']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                return false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }

        return view('upload.media');
        }
        else{
            return redirect()->action('HomeController@index');
        }
    }
    
     public function speakers()
    {
        if (Auth::check()) {

            $data = DB::table('temp_profiles')
            ->where('type', '=','speakers')
            ->whereNotNull('firstname')->latest()->paginate(10);
            return view('speakers.index', compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    
    public function media(Request $request)
    {
       if (Auth::check()) {

            $data = DB::table('temp_profiles')
            ->where('type', '=','media')
            ->whereNotNull('firstname')->latest()->paginate(10);
            return view('speakers.media', compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        } 
    }
    
    
    public function media2(Request $request)
    {
       if (Auth::check()) {

            $data = DB::table('temp_profiles')
            ->where('type', '=','media')
            ->whereNotNull('firstname')->latest()->paginate(10);
            return view('media.approve', compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        } 
    }
    
    public function invoice_account(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                $data = DB::table('images')->latest()->get();
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('title'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('title')) ? true : false;
                            });
                        }
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['title']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['size']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                return false;
                            });
                        }
                    })
                    ->smart(true)
                    ->startsWithSearch()
                    ->make(true);
            }

        return view('upload.account');
        }
        else{
            return redirect()->action('HomeController@index');
        }
    }
}

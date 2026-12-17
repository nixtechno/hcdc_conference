<?php

namespace App\Http\Controllers;

use App\Models\Temp_profile;
use Illuminate\Http\Request;
use App\DataTables\ProfilesDataTable;
use Intervention\Image\ImageManager;
use App\Exports\ProfilesExport;
use App\Imports\ProfilesImport;
use Maatwebsite\Excel\Facades\Excel;
Use Auth;
use Image;
use File;
use Session;
use DB;
use Mail;
use DataTables;
use App\Models\Activitylog;
use App\Models\Invoice;
use App\Models\Badge_to_profile;
use App\Models\Sponsors_to_profile;
use App\Models\Sponsor;
// use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Str; 

class TempprofileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        
        $this->middleware('permission:profile-approve', ['only' => ['index']]);
    }

    public function index(Request $request)
    {
        if (Auth::check()) {
            $projects = DB::table('projects')
                ->where('id', '=', session('project_id'))
                ->first();
            if ($request->ajax()) {
                
                $data = Temp_profile::where('project_id', '=', session('project_id'))->latest()->get();
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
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

        // return view('tempprofile.index',compact('projects'))
        return view('tempprofile.index',compact('projects'))
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }

    public function create()
    {
    
    }
    
     public function store(Request $request)
    {
        
    }   
     

    public function show(Temp_profile $temp)
    {
        return view('financials.create',compact('temp'));
    }
    
    public function acctShow(Temp_profile $temp)
    {
        return view('financials.creatAcc',compact('temp'));
    }
    
    public function accounts(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {

                $data = Temp_profile::latest()->where('project_id', '=', session('project_id'))->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if (!empty($request->get('email'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                return Str::contains($row['email'], $request->get('email')) ? true : false;
                            });
                        }
                    
                        if (!empty($request->get('search'))) {
                            $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                                if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                                    return true;
                                } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                                return true;
                                }
                                 elseif (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                                } elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                                return true;
                                }elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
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

        return view('tempprofile.account')
        ;}
        else{
            return redirect()->action('HomeController@index');
        }
    }
}

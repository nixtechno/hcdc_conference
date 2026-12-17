<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use Auth;
use DB;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Sponsors_to_profile;

class SponsorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     
     function __construct()
    {
        $this->middleware('permission:sponsor-list|sponsor-create|sponsor-edit|sponsor-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:sponsor-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:sponsor-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:sponsor-delete', ['only' => ['destroy','trash']]);
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            
            $count = DB::table('sponsors')
            ->count('id');
            $tcount = DB::table('sponsors')
            ->where('trash', 0)
            ->count('id');
            if ($request->ajax()) {
                $data = Sponsor::latest()->get();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }

            return view('sponsor.index')
            ->with('count', $count)
            ->with('tcount', $tcount);
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    


    public function trash()
    {
        // die();
        if (Auth::check()) {
            // $trash = 0;
            $spons = Sponsor::latest()
            ->where('trash', 0)
            ->get();
            $tcount = DB::table('sponsors')
            ->where('trash', 0)
            ->count('id');
            return view('sponsor.trash')
            ->with('spons', $spons)
            ->with('tcount', $tcount);
        } else {
            // dd();
            return redirect()->action('HomeController@index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('sponsor.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->input('short_name'));
        $spons = new Sponsor();
        $spons->company_name = $request->input('company_name');
        $spons->short_name = $request->input('short_name');
        $spons->company_description = $request->input('description');
        $spons->category = $request->input('category');
        $spons->address = $request->input('address');
        $spons->cphone_number = $request->input('cphone_number');
        $spons->cperson = $request->input('cperson');
        $spons->sphone_number = $request->input('sphone_number');
        $spons->sperson = $request->input('sperson');
        $spons->trash = 0;
        $spons->save();
        return redirect()->action('SponsorController@index');
    }
    
    public function store2(Request $request)
    {
        // dd($request->input('short_name'));
        $spons = new Sponsor();
        $spons->company_name = $request->input('company_name');
        $spons->short_name = $request->input('short_name');
        $spons->company_description = $request->input('description');
        $spons->category = $request->input('category');
        $spons->address = $request->input('address');
        $spons->cphone_number = $request->input('cphone_number');
        $spons->cperson = $request->input('cperson');
        $spons->sphone_number = $request->input('sphone_number');
        $spons->sperson = $request->input('sperson');
        $spons->trash = 0;
        $spons->save();
        return redirect()->action('SponsorController@sales');
    }




    /**
     * Display the specified resource.
     *
     * @param  \App\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function show(Sponsor $sponsor)
    {
        $profiles= DB::table('sponsors_to_profiles')
        ->leftjoin('sponsors','sponsors.id', '=', 'sponsors_to_profiles.sponsor_id')
        ->join('profiles','profiles.id', '=', 'sponsors_to_profiles.profile_id')
        ->where('sponsors_to_profiles.sponsor_id', '=', $sponsor['id'])
        ->get();
        $count = DB::table('sponsors_to_profiles')
        ->where('sponsors_to_profiles.sponsor_id', '=', $sponsor['id'])
        ->count('id');
        $i = 1;
        return view('sponsor.show', compact('sponsor','profiles','i','count'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function edit(Sponsor $sponsor)
    {
        return view('sponsor.edit', compact('sponsor'));
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sponsor $sponsor)
    {
        $postData = $request->except('_method', '_token', 'submit');
        $sponsor->update($postData);

        return redirect()->action('SponsorController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function destroy($sponsor_id)
    {
        Sponsor::find($sponsor_id)->delete();
        
        return response()->json(['success' => "Sponsor Deleted successfully."]);
    }

    public function deleteAll(Request $request)
    {
        $ids = $request->ids;
        DB::table("sponsors")->whereIn('id', explode(",", $ids))->delete();
        return response()->json(['success' => "Sponsors Deleted successfully."]);
    }
    
    public function sales(Request $request)
    {
        if (Auth::check()) {
            
            $count = DB::table('sponsors')
            ->count('id');
            $tcount = DB::table('sponsors')
            ->where('trash', 0)
            ->count('id');
            if ($request->ajax()) {
                $data = Sponsor::latest()->get();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }

            return view('sponsor.sales')
            ->with('count', $count)
            ->with('tcount', $tcount);
        } else {
            return redirect()->action('HomeController@index');
        }
    }
    public function salescreate(Request $request)
    {
        if (Auth::check()) {
             return view('sponsor.salescreate');
        } else {
            return redirect()->action('HomeController@index');
        }
    }
}

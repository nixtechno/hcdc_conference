<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Auth;
use DB;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\ImageManagerStatic as Image;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::check()) {
        $projects = Project::latest()->where('id', '=', session('project_id'))->paginate(5);
        $proj = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();

        return view('project.index', compact('projects','proj'))
        ->with('i', (request()->input('page', 1) - 1) * 5);
        }else{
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
        $projects = DB::table('projects')
        ->where('id', '=', session('project_id'))
        ->first();
        return view('project.create')
        ->with('proj',$projects);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $project = new Project();
        $project->name = $request->input('pname');
        $project->short_name = $request->input('sname');
        $project->event_start = $request->input('event_start');
        $project->event_end = $request->input('event_end');
        $project->venue = $request->input('venue');
        $project->location = $request->input('location');
        $project->eventcode = $request->input('event_code');
        $project->description = $request->input('description');
        if ($request->file('passport')) {

            $image = $request->file('passport');
            $filename = date('Y-m-d-H') . '-' . $image->getClientOriginalName();
            $path = 'uploads/projects/' . $filename;
            Image::make($image->getRealPath())->resize(200, 200)->save($path);
            $project->passport = $path;
        }
        $project->save();
        return view('dashboard.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function show(Project $project)
    {
   
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function edit(Project $project)
    {
        die('Alive');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function destroy(Project $project)
    {
        //
    }
}

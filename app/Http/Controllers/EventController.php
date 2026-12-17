<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Event_profile;
use App\Models\Profile;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Str;
// use App\Imports\EventsImport;
// use Maatwebsite\Excel\Facades\Excel;
use Auth;
use Image;
use File;
use Session;
use DB;
use Mail;
use Maatwebsite\Excel\Concerns\Importable;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $events = Event::latest()->paginate(5);

        return view('events.index', compact('events'))
        ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function aindex(Request $request)
    {
        if ($request->ajax()) {
            $data = Profile::where('approval', '=', 1)->latest()->get();
            return DataTables::of($data)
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
                            } else if (Str::contains(Str::lower($row['name']), Str::lower($request->get('search')))) {
                                return true;
                            }

                            return false;
                        });
                    }
                })
                ->addColumn('action', function ($row) {

                    $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('events.assign');
    }


    public function create()
    {
        
    }

    public function eventAttend(Event $event)
    {
        $profile = Profile::all();
        $event = Event::all();
        $mssg = '';
        return view('events.attendance')
        ->with('mssg', $mssg)
        ->with('profile', $profile);
    }

    public function event_attend()
    {
        $events = Event::latest()->get();

        return view('events.log', compact('events'))
        ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function eimport(Request $request)
    {

        $arra = Excel::toArray(new EventsImport, request()->file('file'));
        foreach ($arra as $rowd) {
            foreach ($rowd as $row) {
                $profile = new Event_profile();
                $profile->event_id = $request->input('event_id');
                $profile->title = $row['title'];
                $profile->firstname = $row['firstname'];
                $profile->lastname = $row['lastname'];
                $profile->email = $row['email'];
                $profile->position = $row['position'];
                $profile->organisation = $row['organisation'];
                $profile->type = $row['type'];
                $profile->profile_id = 0;
                $profile->project_id = 1;
                $profile->save();
            }
        }
        return back();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $event = new Event();
        $event->event_name = $request->input('event_name');
        $event->capacity = $request->input('capacity');
        $event->scheduled_date = $request->input('scheduled_date');
        $event->description = $request->input('description');
        $event->project_id = 1;
        $event->save();
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Event  $event
     * @return \Illuminate\Http\Response
     */
    
    public function show(Request $request, Event $event)
    {
        $attendees = DB::table("event_profiles")
        ->where("event_id", $event['id'])
        ->latest()->get();
        return view('events.show', compact('event','attendees'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Event $event)
    {
        $postData = $request->except('_method', '_token', 'submit');
        $event->update($postData);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
        ->with('success', 'Event deleted successfully');
    }
}

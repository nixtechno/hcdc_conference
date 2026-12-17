<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\SpeakerLanding;
use App\Models\AgendaLanding;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $speakers = SpeakerLanding::orderBy('placement')->get();
        $agenda   = AgendaLanding::orderBy('placement')->get();

        return view('landing.index', compact('speakers', 'agenda'));
    }

    /* ---------------- SPEAKERS ---------------- */
    public function speaker_landing_store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:150',
            'designation'  => 'nullable|string|max:150',
            'organization' => 'nullable|string',
            'placement'    => 'nullable|integer',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $ext      = $request->file('image')->extension();
            $filename = time() . '_' . Str::random(16) . '.' . $ext;
            $request->file('image')->move(public_path('uploads/speakers'), $filename);
            $data['image'] = 'uploads/speakers/' . $filename;
        }

        SpeakerLanding::create($data);

        return back()->with('success', 'Speaker added successfully.');
    }

    public function speaker_landing_update(Request $request)
    {
        $request->validate([
            'id'           => 'required|exists:speaker_landing,id',
            'name'         => 'required|string|max:150',
            'designation'  => 'nullable|string|max:150',
            'organization' => 'nullable|string|max:1000',
            'placement'    => 'nullable|integer',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $speaker = SpeakerLanding::findOrFail($request->id);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $ext      = $request->file('image')->extension();
            $filename = time() . '_' . Str::random(16) . '.' . $ext;
            $request->file('image')->move(public_path('uploads/speakers'), $filename);
            $data['image'] = 'uploads/speakers/' . $filename;
        }

        $speaker->update($data);

        return back()->with('success', 'Speaker updated successfully.');
    }

    public function speaker_landing_delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:speaker_landing,id',
        ]);

        SpeakerLanding::findOrFail($request->id)->delete();

        return back()->with('success', 'Speaker deleted successfully.');
    }

    /* ---------------- AGENDA ---------------- */
    public function agenda_landing_store(Request $request)
    {
        $request->validate([
            'day'                 => 'required|string|max:50',
            'start_time'          => 'required|string|max:50',
            'end_time'            => 'required|string|max:50',
            'speaker_name'        => 'nullable|string|max:150',
            'session_name'        => 'required|string|max:255',
            'session_description' => 'nullable|string',
            'placement'           => 'nullable|integer',
            'image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $ext      = $request->file('image')->extension();
            $filename = time() . '_' . Str::random(16) . '.' . $ext;
            $request->file('image')->move(public_path('uploads/agenda'), $filename);
            $data['image'] = 'uploads/agenda/' . $filename;
        }

        AgendaLanding::create($data);

        return back()->with('success', 'Agenda item added successfully.');
    }

    public function agenda_landing_update(Request $request)
    {
        $request->validate([
            'id'                  => 'required|exists:agenda_landing,id',
            'day'                 => 'required|string|max:50',
            'start_time'          => 'required|string|max:50',
            'end_time'            => 'required|string|max:50',
            'speaker_name'        => 'nullable|string|max:150',
            'session_name'        => 'required|string|max:255',
            'session_description' => 'nullable|string',
            'placement'           => 'nullable|integer',
            'image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $agenda = AgendaLanding::findOrFail($request->id);
        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $ext      = $request->file('image')->extension();
            $filename = time() . '_' . Str::random(16) . '.' . $ext;
            $request->file('image')->move(public_path('uploads/agenda'), $filename);
            $data['image'] = 'uploads/agenda/' . $filename;
        }

        $agenda->update($data);

        return back()->with('success', 'Agenda item updated successfully.');
    }

    public function agenda_landing_delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:agenda_landing,id',
        ]);

        AgendaLanding::findOrFail($request->id)->delete();

        return back()->with('success', 'Agenda item deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\SpeakerApplication;
use App\Support\SpeakerProgramme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Host admin → Speakers (/host/speakers): applications from the public speaker form, filtered by
 * track and searchable, each with its full abstract, biography and headshot, plus a CSV export.
 */
class SpeakerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:speaker-manage']);
    }

    public function index(Request $request)
    {
        $track = array_key_exists($request->query('track'), SpeakerProgramme::TRACKS) ? $request->query('track') : '';
        $q = trim((string) $request->query('q'));

        $applications = SpeakerApplication::query()
            ->search($q)
            ->when($track !== '', fn ($query) => $query->where('track', $track))
            ->latest()->latest('id')
            ->paginate(25)
            ->withQueryString();

        $counts = SpeakerApplication::selectRaw('track, count(*) as n')->groupBy('track')->pluck('n', 'track');

        return view('host.speakers', [
            'applications' => $applications,
            'counts' => $counts,
            'total' => $counts->sum(),
            'track' => $track,
            'q' => $q,
        ]);
    }

    public function show(SpeakerApplication $application)
    {
        return view('host.speaker', ['application' => $application]);
    }

    public function photo(SpeakerApplication $application)
    {
        abort_unless($application->photo_path && Storage::disk('local')->exists($application->photo_path), 404);

        return Storage::disk('local')->response($application->photo_path, null, ['Cache-Control' => 'private, max-age=3600']);
    }

    public function export()
    {
        $columns = [
            'submitted' => 'Submitted', 'title' => 'Title', 'firstname' => 'First name', 'lastname' => 'Last name', 'email' => 'Email',
            'contactnumber' => 'Phone', 'organisation' => 'Organisation', 'position' => 'Designation', 'location' => 'Country',
            'track_name' => 'Track', 'format' => 'Format', 'talk_title' => 'Proposed title', 'abstract' => 'Abstract', 'bio' => 'Biography',
            'linkedin' => 'LinkedIn', 'twitter' => 'X', 'facebook' => 'Facebook',
        ];

        return response()->streamDownload(function () use ($columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads the UTF-8 (₦, ’, accents)
            fputcsv($out, array_values($columns));
            SpeakerApplication::orderBy('created_at')->orderBy('id')->chunk(200, function ($rows) use ($out, $columns) {
                foreach ($rows as $row) {
                    fputcsv($out, array_map(function ($key) use ($row) {
                        $value = $key === 'submitted' ? $row->created_at->format('Y-m-d H:i') : (string) $row->{$key};

                        return preg_match('/^[=+\-@]/', $value) ? "'".$value : $value; // no formulas in Excel
                    }, array_keys($columns)));
                }
            });
            fclose($out);
        }, 'hcdc-2027-speaker-applications.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

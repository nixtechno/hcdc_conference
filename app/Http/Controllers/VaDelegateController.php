<?php

namespace App\Http\Controllers;

use App\Constants\DelegateStatus;
use App\Models\VaAttendance;
use App\Models\VaCertificate;
use App\Models\VaDelegate;
use App\Models\VaDelegateLog;
use App\Models\VaEvent;
use App\Models\VaPoll;
use App\Models\VaQuestion;
use App\Models\VaSession;
use App\Models\VaSetting;
use App\Models\Profile;
use App\Models\Project;
use App\Services\VaDelegateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VaDelegateController extends Controller
{
    protected VaDelegateService $service;

    public function __construct(VaDelegateService $service)
    {
        $this->service = $service;
    }

    // ── Dashboard ──────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $event = VaEvent::current();

        $stats = [
            'total'     => VaDelegate::count(),
            'pending'   => VaDelegate::where('status', DelegateStatus::PENDING)->count(),
            'verified'  => VaDelegate::where('status', DelegateStatus::VERIFIED)->count(),
            'paid'      => VaDelegate::where('status', DelegateStatus::PAID)->count(),
            'active'    => VaDelegate::where('status', DelegateStatus::ACTIVE)->count(),
            'completed' => VaDelegate::where('status', DelegateStatus::COMPLETED)->count(),
        ];

        $recentDelegates = VaDelegate::with('event')
            ->latest()
            ->take(10)
            ->get();

        $eventStats = $event ? [
            'sessions'    => $event->sessions()->count(),
            'live'        => $event->sessions()->where('status', 'live')->count(),
            'questions'   => VaQuestion::whereHas('session', fn($q) => $q->where('va_event_id', $event->id))->count(),
            'certificates' => VaCertificate::where('va_event_id', $event->id)->count(),
        ] : [];

        return view('virtual-attendance.dashboard', compact('stats', 'recentDelegates', 'event', 'eventStats'));
    }

    // ── Attendees list ─────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = VaDelegate::with('event');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $statusCounts = VaDelegate::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $delegates     = $query->latest()->paginate(20)->appends($request->query());
        $statusOptions = DelegateStatus::all();

        return view('virtual-attendance.index', compact('delegates', 'statusOptions', 'statusCounts'));
    }

    // ── Add Bcommz profiles as attendees ─────────────────────────────────────

    public function addProfiles(Request $request)
    {
        $settings = VaSetting::current();
        $selectedProjectId = array_key_exists('project_id', $request->query())
            ? $request->input('project_id')
            : $settings->selected_project_id;

        $query = Profile::with('project')
            ->whereNotNull('email')
            ->where('email', '<>', '')
            ->whereDoesntHave('virtualAttendee');

        if ($selectedProjectId) {
            $query->where('project_id', $selectedProjectId);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($profileQuery) use ($search) {
                $profileQuery
                    ->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('organisation', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        $profiles = $query
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->paginate(25)
            ->appends($request->query());

        $projects = Project::orderBy('name')->get();
        $profileTypes = Profile::query()
            ->whereNotNull('type')
            ->where('type', '<>', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('virtual-attendance.add-profiles', compact(
            'profiles',
            'projects',
            'profileTypes',
            'selectedProjectId'
        ));
    }

    public function storeProfiles(Request $request)
    {
        $data = $request->validate([
            'profile_ids' => 'required|array|min:1',
            'profile_ids.*' => 'required|integer|exists:profiles,id',
        ]);

        $profiles = Profile::whereIn('id', array_unique($data['profile_ids']))
            ->get()
            ->unique(fn($profile) => strtolower(trim($profile->email)));
        $added = 0;

        foreach ($profiles as $profile) {
            if ($this->service->syncVirtualAttendeeProfile($profile, true)) {
                $added++;
            }
        }

        return redirect()
            ->route('va.index')
            ->with('success', "{$added} profile(s) added to Virtual Attendance as attendees.");
    }

    // ── Attendee detail ───────────────────────────────────────────────────────

    public function show(VaDelegate $delegate)
    {
        $delegate->load(['event', 'attendances.session', 'certificate', 'logs.admin', 'questions.session']);
        $statusOptions = DelegateStatus::all();

        return view('virtual-attendance.show', compact('delegate', 'statusOptions'));
    }

    public function legacyShow(VaDelegate $delegate)
    {
        return redirect()->route('va.show', $delegate);
    }

    // ── Status update ──────────────────────────────────────────────────────────

    public function updateStatus(Request $request, VaDelegate $delegate)
    {
        $request->validate(['status' => 'required|in:' . implode(',', DelegateStatus::all())]);

        $this->service->transition($delegate, $request->status, $request->only('note') ?: []);

        return redirect()->back()->with('success', 'Attendee status updated.');
    }

    // ── Manual verify ──────────────────────────────────────────────────────────

    public function verify(VaDelegate $delegate)
    {
        if (!$delegate->verified) {
            $delegate->update(['verified' => true]);
            $this->service->transition($delegate, DelegateStatus::VERIFIED);
        }

        return redirect()->back()->with('success', 'Attendee email marked as verified.');
    }

    // ── Events management ──────────────────────────────────────────────────────

    public function events()
    {
        $events = VaEvent::withCount(['sessions', 'delegates'])->latest()->paginate(15);
        return view('virtual-attendance.events', compact('events'));
    }

    public function storeEvent(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'tagline'      => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'cover_image'  => 'nullable|string|max:500',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date',
            'status'       => 'required|in:draft,upcoming,live,ended',
            'location'     => 'nullable|string|max:255',
            'organizer'    => 'nullable|string|max:255',
            'ticket_price' => 'nullable|numeric|min:0',
            'currency'     => 'nullable|string|max:10',
            'tags'         => 'nullable|string',
        ]);

        if (!empty($data['tags'])) {
            $data['tags'] = array_filter(array_map('trim', explode(',', $data['tags'])));
        }

        VaEvent::create($data);

        return redirect()->route('va.events')->with('success', 'Event created.');
    }

    public function updateEvent(Request $request, VaEvent $event)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'tagline'      => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'cover_image'  => 'nullable|string|max:500',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date',
            'status'       => 'required|in:draft,upcoming,live,ended',
            'location'     => 'nullable|string|max:255',
            'organizer'    => 'nullable|string|max:255',
            'ticket_price' => 'nullable|numeric|min:0',
            'currency'     => 'nullable|string|max:10',
            'tags'         => 'nullable|string',
        ]);

        if (!empty($data['tags'])) {
            $data['tags'] = array_filter(array_map('trim', explode(',', $data['tags'])));
        }

        $event->update($data);

        return redirect()->route('va.events')->with('success', 'Event updated.');
    }

    // ── Sessions management ────────────────────────────────────────────────────

    public function sessions()
    {
        $sessions = VaSession::with('event')->latest()->paginate(20);
        $events   = VaEvent::orderBy('title')->get();
        return view('virtual-attendance.sessions', compact('sessions', 'events'));
    }

    public function storeSession(Request $request)
    {
        $data = $request->validate([
            'va_event_id'    => 'required|exists:va_events,id',
            'title'          => 'required|string|max:255',
            'speaker'        => 'nullable|string|max:255',
            'speaker_title'  => 'nullable|string|max:255',
            'speaker_avatar' => 'nullable|string|max:500',
            'description'    => 'nullable|string',
            'youtube_id'     => 'nullable|string|max:100',
            'date'           => 'nullable|date',
            'start_time'     => 'nullable|string|max:10',
            'end_time'       => 'nullable|string|max:10',
            'status'         => 'required|in:upcoming,live,ended',
            'track'          => 'nullable|string|max:100',
            'tags'           => 'nullable|string',
        ]);

        if (!empty($data['tags'])) {
            $data['tags'] = array_filter(array_map('trim', explode(',', $data['tags'])));
        }

        VaSession::create($data);

        return redirect()->route('va.sessions')->with('success', 'Session created.');
    }

    public function updateSession(Request $request, VaSession $session)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'speaker'        => 'nullable|string|max:255',
            'speaker_title'  => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'youtube_id'     => 'nullable|string|max:100',
            'date'           => 'nullable|date',
            'start_time'     => 'nullable|string|max:10',
            'end_time'       => 'nullable|string|max:10',
            'status'         => 'required|in:upcoming,live,ended',
            'track'          => 'nullable|string|max:100',
        ]);

        $session->update($data);

        return redirect()->route('va.sessions')->with('success', 'Session updated.');
    }

    // ── Q&A management ─────────────────────────────────────────────────────────

    public function questions(Request $request)
    {
        $query = VaQuestion::with(['session', 'delegate']);

        if ($request->filled('session_id')) {
            $query->where('va_session_id', $request->session_id);
        }

        if ($request->boolean('unanswered')) {
            $query->where('is_answered', false);
        }

        $questions = $query->orderByDesc('upvotes')->paginate(30)->appends($request->query());
        $sessions  = VaSession::orderBy('title')->get();

        return view('virtual-attendance.questions', compact('questions', 'sessions'));
    }

    public function markAnswered(VaQuestion $question)
    {
        $question->update(['is_answered' => !$question->is_answered]);
        return redirect()->back()->with('success', 'Question updated.');
    }

    // ── Polls management ───────────────────────────────────────────────────────

    public function polls(Request $request)
    {
        $polls    = VaPoll::with(['session', 'options'])->latest()->paginate(20);
        $sessions = VaSession::orderBy('title')->get();
        return view('virtual-attendance.polls', compact('polls', 'sessions'));
    }

    public function storePoll(Request $request)
    {
        $data = $request->validate([
            'va_session_id' => 'required|exists:va_sessions,id',
            'question'      => 'required|string',
            'ends_at'       => 'nullable|date',
            'options'       => 'required|array|min:2',
            'options.*'     => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($data) {
            $poll = VaPoll::create([
                'va_session_id' => $data['va_session_id'],
                'question'      => $data['question'],
                'ends_at'       => $data['ends_at'] ?? null,
                'status'        => 'active',
            ]);

            foreach ($data['options'] as $label) {
                $poll->options()->create(['label' => $label]);
            }
        });

        return redirect()->route('va.polls')->with('success', 'Poll created.');
    }

    public function togglePoll(VaPoll $poll)
    {
        $poll->update(['status' => $poll->status === 'active' ? 'closed' : 'active']);
        return redirect()->back()->with('success', 'Poll status toggled.');
    }

    // ── Certificates ───────────────────────────────────────────────────────────

    public function certificates(Request $request)
    {
        $certificates = VaCertificate::with(['delegate', 'event'])->latest('issued_at')->paginate(20);
        return view('virtual-attendance.certificates', compact('certificates'));
    }

    public function issueCertificate(VaDelegate $delegate)
    {
        $event = VaEvent::current();

        if (!$event) {
            return redirect()->back()->with('error', 'No active event found.');
        }

        $cert = $this->service->issueCertificate($delegate, $event);

        return redirect()->back()->with('success', "Certificate issued: {$cert->credential_id}");
    }

    // ── Settings ───────────────────────────────────────────────────────────────

    public function settings()
    {
        $settings = VaSetting::current();
        $selectedProjectId = $settings->selected_project_id;
        $selectedTypes = $settings->profile_types ?: [VaDelegateService::PROFILE_TYPE];
        $projects = Project::orderBy('name')->get();

        $profileTypes = Profile::query()
            ->whereNotNull('type')
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->filter()
            ->merge($selectedTypes)
            ->map(fn($type) => strtoupper(trim($type)))
            ->unique()
            ->sort()
            ->values();

        $eligibleProfiles = Profile::query()
            ->when($selectedProjectId, fn($query) => $query->where('project_id', $selectedProjectId))
            ->whereIn(
                DB::raw("UPPER(TRIM(REPLACE(REPLACE(type, '-', ' '), '_', ' ')))"),
                array_map(fn($type) => strtoupper(trim($type)), $selectedTypes)
            )
            ->count();

        $linkedProfiles = VaDelegate::whereNotNull('profile_id')->count();

        return view('virtual-attendance.settings', compact(
            'settings',
            'projects',
            'selectedProjectId',
            'selectedTypes',
            'profileTypes',
            'eligibleProfiles',
            'linkedProfiles'
        ));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'selected_project_id' => 'nullable|exists:projects,id',
            'profile_types' => 'required|array|min:1',
            'profile_types.*' => 'required|string|max:120',
        ]);

        $types = collect($data['profile_types'])
            ->map(fn($type) => strtoupper(trim($type)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $settings = VaSetting::current();
        $settings->update([
            'selected_project_id' => $data['selected_project_id'] ?? null,
            'profile_types' => $types,
        ]);

        $synced = 0;
        Profile::query()
            ->when($settings->selected_project_id, fn($query) => $query->where('project_id', $settings->selected_project_id))
            ->whereNotNull('email')
            ->orderBy('id')
            ->chunkById(200, function ($profiles) use (&$synced) {
                foreach ($profiles as $profile) {
                    if ($this->service->syncVirtualAttendeeProfile($profile)) {
                        $synced++;
                    }
                }
            });

        return redirect()
            ->route('va.settings')
            ->with('success', "Virtual Attendance settings updated. {$synced} eligible profile(s) synchronized.");
    }
}

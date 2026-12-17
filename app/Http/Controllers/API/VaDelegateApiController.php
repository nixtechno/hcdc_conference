<?php

namespace App\Http\Controllers\API;

use App\Constants\DelegateStatus;
use App\Http\Controllers\Controller;
use App\Models\VaAttendance;
use App\Models\VaCertificate;
use App\Models\VaDelegate;
use App\Models\VaEvent;
use App\Models\VaPoll;
use App\Models\VaPollOption;
use App\Models\VaPollVote;
use App\Models\VaQuestion;
use App\Models\VaSession;
use App\Services\VaDelegateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class VaDelegateApiController extends Controller
{
    protected VaDelegateService $service;

    public function __construct(VaDelegateService $service)
    {
        $this->service = $service;
    }

    // ════════════════════════════════════════════════════════════════════════
    //  PUBLIC ENDPOINTS (no auth)
    // ════════════════════════════════════════════════════════════════════════

    public function registrationDisabled()
    {
        return response()->json([
            'message' => 'Self-registration is disabled. Virtual attendee access is managed by the event organiser.',
        ], 403);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:va_delegates,email',
            'phone'     => 'nullable|string|max:30',
            'password'  => 'required|string|min:6|confirmed',
            'company'   => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
        ]);

        $event = VaEvent::current();

        if (!$event) {
            return response()->json(['message' => 'No active event found.'], 422);
        }

        $delegate = $this->service->register($data, $event);

        return response()->json([
            'message'            => 'Registration successful. Please check your email to verify your account.',
            'delegate_id'        => $delegate->id,
            'verification_token' => $delegate->email_verification_token, // expose for testing; remove in prod
        ], 201);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        try {
            $delegate = $this->service->verifyEmail($request->token);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json(['message' => 'Invalid or expired verification token.'], 422);
        }

        return response()->json(['message' => 'Email verified. You can now log in and complete payment.', 'status' => $delegate->status]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $delegate = VaDelegate::where('email', strtolower(trim($request->email)))->first();

        if (!$delegate || !Hash::check($request->password, $delegate->password)) {
            return response()->json(['message' => 'Invalid email or password.'], 401);
        }

        if (!$delegate->verified) {
            return response()->json(['message' => 'Please verify your email first.'], 403);
        }

        $token = $delegate->createToken('delegate-app')->plainTextToken;

        return response()->json([
            'token'    => $token,
            'delegate' => $this->formatDelegate($delegate),
        ]);
    }

    // ════════════════════════════════════════════════════════════════════════
    //  DELEGATE PROTECTED ENDPOINTS (auth:sanctum via va_delegates guard)
    // ════════════════════════════════════════════════════════════════════════

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request)
    {
        return response()->json($this->formatDelegate($request->user()));
    }

    // ── Event + sessions ───────────────────────────────────────────────────

    public function event()
    {
        $event = VaEvent::current();

        if (!$event) {
            return response()->json(['message' => 'No event found.'], 404);
        }

        $sessions = $event->sessions()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->map(fn($s) => $this->formatSession($s));

        return response()->json([
            'event'    => $this->formatEvent($event),
            'sessions' => $sessions,
        ]);
    }

    public function session(Request $request, VaSession $session)
    {
        $delegate = $request->user();

        $session->load(['polls.options', 'questions' => fn($q) => $q->orderByDesc('upvotes')]);

        $myVotes = $delegate
            ? VaPollVote::where('va_delegate_id', $delegate->id)
                ->whereIn('va_poll_id', $session->polls->pluck('id'))
                ->pluck('va_poll_option_id', 'va_poll_id')
            : collect();

        $polls = $session->polls->map(function ($poll) use ($myVotes) {
            return [
                'id'         => $poll->id,
                'question'   => $poll->question,
                'status'     => $poll->status,
                'ends_at'    => $poll->ends_at,
                'my_vote'    => $myVotes->get($poll->id),
                'options'    => $poll->options->map(fn($o) => [
                    'id'    => $o->id,
                    'label' => $o->label,
                    'votes' => $o->votes,
                ]),
            ];
        });

        return response()->json([
            'session'   => $this->formatSession($session),
            'polls'     => $polls,
            'questions' => $session->questions->map(fn($q) => [
                'id'            => $q->id,
                'body'          => $q->body,
                'delegate_name' => $q->delegate_name,
                'upvotes'       => $q->upvotes,
                'is_answered'   => $q->is_answered,
                'created_at'    => $q->created_at,
            ]),
        ]);
    }

    // ── Attendance ─────────────────────────────────────────────────────────

    public function joinSession(Request $request, VaSession $session)
    {
        $delegate   = $request->user();
        $attendance = $this->service->joinSession($delegate, $session->id);

        return response()->json(['joined_at' => $attendance->joined_at, 'attendance_id' => $attendance->id]);
    }

    public function leaveSession(Request $request, VaSession $session)
    {
        $delegate   = $request->user();
        $attendance = $this->service->leaveSession($delegate, $session->id);

        if (!$attendance) {
            return response()->json(['message' => 'No active attendance record found.'], 404);
        }

        return response()->json(['left_at' => $attendance->left_at, 'duration_minutes' => $attendance->duration_minutes]);
    }

    // ── Q&A ────────────────────────────────────────────────────────────────

    public function submitQuestion(Request $request, VaSession $session)
    {
        $request->validate(['body' => 'required|string|max:1000']);

        $delegate = $request->user();

        $question = VaQuestion::create([
            'va_session_id'  => $session->id,
            'va_delegate_id' => $delegate->id,
            'delegate_name'  => $delegate->name,
            'body'           => $request->body,
        ]);

        return response()->json([
            'id'            => $question->id,
            'body'          => $question->body,
            'delegate_name' => $question->delegate_name,
            'upvotes'       => 0,
            'is_answered'   => false,
        ], 201);
    }

    public function upvoteQuestion(Request $request, VaQuestion $question)
    {
        $question->increment('upvotes');
        return response()->json(['upvotes' => $question->fresh()->upvotes]);
    }

    // ── Polls ──────────────────────────────────────────────────────────────

    public function votePoll(Request $request, VaPoll $poll)
    {
        $request->validate(['option_id' => 'required|exists:va_poll_options,id']);

        $delegate = $request->user();

        if ($poll->status === 'closed') {
            return response()->json(['message' => 'This poll is closed.'], 422);
        }

        $alreadyVoted = VaPollVote::where('va_poll_id', $poll->id)
            ->where('va_delegate_id', $delegate->id)
            ->exists();

        if ($alreadyVoted) {
            return response()->json(['message' => 'You have already voted on this poll.'], 409);
        }

        $option = VaPollOption::where('id', $request->option_id)
            ->where('va_poll_id', $poll->id)
            ->firstOrFail();

        DB::transaction(function () use ($poll, $option, $delegate) {
            VaPollVote::create([
                'va_poll_id'        => $poll->id,
                'va_poll_option_id' => $option->id,
                'va_delegate_id'    => $delegate->id,
            ]);

            $option->increment('votes');
        });

        return response()->json([
            'message'   => 'Vote recorded.',
            'option_id' => $option->id,
            'options'   => $poll->fresh()->options->map(fn($o) => ['id' => $o->id, 'label' => $o->label, 'votes' => $o->votes]),
        ]);
    }

    // ── Payment ────────────────────────────────────────────────────────────

    public function verifyPayment(Request $request)
    {
        $request->validate(['reference' => 'required|string']);

        $delegate = $request->user();

        if ($delegate->paid) {
            return response()->json(['message' => 'Payment already confirmed.', 'delegate' => $this->formatDelegate($delegate)]);
        }

        // TODO: call Paystack verify endpoint here and assert status === 'success'
        // For now we trust the reference is valid (wire in real Paystack check before prod)
        $delegate = $this->service->confirmPayment($delegate, $request->reference);

        return response()->json([
            'message'  => 'Payment confirmed. Portal access unlocked.',
            'delegate' => $this->formatDelegate($delegate),
        ]);
    }

    // ── Certificate ────────────────────────────────────────────────────────

    public function myCertificate(Request $request)
    {
        $delegate = $request->user();
        $event    = VaEvent::current();

        $cert = VaCertificate::where('va_delegate_id', $delegate->id)
            ->where('va_event_id', optional($event)->id)
            ->first();

        if (!$cert) {
            return response()->json(['message' => 'Certificate not yet issued.'], 404);
        }

        return response()->json([
            'credential_id'    => $cert->credential_id,
            'delegate_name'    => $cert->delegate_name,
            'event_title'      => $cert->event_title,
            'sessions_attended' => $cert->sessions_attended,
            'issued_at'        => $cert->issued_at,
        ]);
    }

    // ════════════════════════════════════════════════════════════════════════
    //  ADMIN ENDPOINTS (bcommz users via auth:sanctum)
    // ════════════════════════════════════════════════════════════════════════

    public function adminDashboard()
    {
        $event = VaEvent::current();

        return response()->json([
            'totals' => [
                'delegates'    => VaDelegate::count(),
                'paid'         => VaDelegate::where('paid', true)->count(),
                'sessions'     => VaSession::count(),
                'questions'    => VaQuestion::count(),
                'polls'        => VaPoll::count(),
                'certificates' => VaCertificate::count(),
            ],
            'by_status' => VaDelegate::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'event' => $event ? $this->formatEvent($event) : null,
        ]);
    }

    public function adminDelegates(Request $request)
    {
        $query = VaDelegate::with('event');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }

        $delegates = $query->latest()->paginate(30);

        return response()->json($delegates);
    }

    public function adminDelegate(VaDelegate $delegate)
    {
        $delegate->load(['attendances.session', 'certificate', 'logs', 'questions.session']);
        return response()->json($delegate);
    }

    public function adminUpdateDelegateStatus(Request $request, VaDelegate $delegate)
    {
        $request->validate(['status' => 'required|in:' . implode(',', DelegateStatus::all())]);
        $this->service->transition($delegate, $request->status);
        return response()->json(['message' => 'Status updated.', 'delegate' => $delegate->fresh()]);
    }

    public function adminIssueCertificate(VaDelegate $delegate)
    {
        $event = VaEvent::current();

        if (!$event) {
            return response()->json(['message' => 'No active event.'], 422);
        }

        $cert = $this->service->issueCertificate($delegate, $event);
        return response()->json(['message' => 'Certificate issued.', 'credential_id' => $cert->credential_id]);
    }

    public function adminAnswerQuestion(VaQuestion $question)
    {
        $question->update(['is_answered' => !$question->is_answered]);
        return response()->json(['is_answered' => $question->fresh()->is_answered]);
    }

    public function adminTogglePoll(VaPoll $poll)
    {
        $poll->update(['status' => $poll->status === 'active' ? 'closed' : 'active']);
        return response()->json(['status' => $poll->fresh()->status]);
    }

    // ════════════════════════════════════════════════════════════════════════
    //  FORMATTERS
    // ════════════════════════════════════════════════════════════════════════

    private function formatDelegate(VaDelegate $d): array
    {
        return [
            'id'              => $d->id,
            'name'            => $d->name,
            'email'           => $d->email,
            'phone'           => $d->phone,
            'company'         => $d->company,
            'job_title'       => $d->job_title,
            'avatar_initials' => $d->avatar_initials,
            'role'            => $d->role,
            'status'          => $d->status,
            'verified'        => $d->verified,
            'paid'            => $d->paid,
            'paid_at'         => $d->paid_at,
            'qr_code'         => $d->qr_code,
            'registered_at'   => $d->created_at,
        ];
    }

    private function formatEvent(VaEvent $e): array
    {
        return [
            'id'           => $e->id,
            'title'        => $e->title,
            'tagline'      => $e->tagline,
            'description'  => $e->description,
            'cover_image'  => $e->cover_image,
            'start_date'   => $e->start_date,
            'end_date'     => $e->end_date,
            'status'       => $e->status,
            'location'     => $e->location,
            'organizer'    => $e->organizer,
            'ticket_price' => $e->ticket_price,
            'currency'     => $e->currency,
            'tags'         => $e->tags ?? [],
        ];
    }

    private function formatSession(VaSession $s): array
    {
        return [
            'id'             => $s->id,
            'va_event_id'    => $s->va_event_id,
            'title'          => $s->title,
            'speaker'        => $s->speaker,
            'speaker_title'  => $s->speaker_title,
            'speaker_avatar' => $s->speaker_avatar,
            'description'    => $s->description,
            'youtube_id'     => $s->youtube_id,
            'date'           => $s->date,
            'start_time'     => $s->start_time,
            'end_time'       => $s->end_time,
            'status'         => $s->status,
            'track'          => $s->track,
            'tags'           => $s->tags ?? [],
        ];
    }
}

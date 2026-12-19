<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Mail\InvitationMail;
use App\Models\Invite;
use App\Support\InviteImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Host admin → Invitations (/host/invitations). The same invitations as bcommz's Invitations menu:
 * list and filter, create one (and email it), email or resend, print the letter, and bulk upload
 * from the template. The bulk upload checks the file first and only imports once every row is fine.
 */
class InvitationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:invite-manage']);
    }

    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['not_sent', 'emailed', 'registered'], true) ? $request->query('status') : 'all';
        $type = in_array($request->query('type'), Invite::TYPES, true) ? $request->query('type') : '';
        $q = trim((string) $request->query('q'));

        $invites = Invite::query()
            ->search($q)
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($status === 'registered', fn ($query) => $query->whereNotNull('registered_at'))
            ->when($status === 'emailed', fn ($query) => $query->whereNull('registered_at')->whereNotNull('emailed_at'))
            ->when($status === 'not_sent', fn ($query) => $query->whereNull('registered_at')->whereNull('emailed_at'))
            ->latest()->latest('id')
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'all' => Invite::count(),
            'not_sent' => Invite::whereNull('registered_at')->whereNull('emailed_at')->count(),
            'emailed' => Invite::whereNull('registered_at')->whereNotNull('emailed_at')->count(),
            'registered' => Invite::whereNotNull('registered_at')->count(),
        ];

        return view('host.invites', compact('invites', 'counts', 'status', 'type', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(Invite::rules() + [
            'send_to' => ['nullable', 'email', 'max:190'],
        ], [
            'guests.*.email.distinct' => 'Each person needs their own email address.',
            'guests.*.email.different' => 'Use a different email address from person 1.',
        ], Invite::attributeNames() + ['send_to' => 'email address to send the code to']);
        $data['location'] = $data['location'] ?? 'Nigeria';

        $invite = new Invite($data);
        $invite->setGuests($data['guests'] ?? null);
        $invite->code = Invite::generateCode();
        $invite->create_user_id = Auth::id();
        $invite->save();

        $people = count($invite->people);
        $for = $people > 1 ? " for {$people} people" : '';
        if ($request->input('then') === 'email') {
            $to = $data['send_to'] ?? $invite->email;
            if ($this->email($invite, $to)) {
                return $this->done("Invitation created{$for}. Code <b>{$invite->code}</b> was emailed to <b>".e($to).'</b>.');
            }

            return $this->done("Invitation created with code <b>{$invite->code}</b>, but the email couldn’t be sent. Check the mail settings, then use Email on the invitation.", 'error');
        }

        return $this->done("Invitation created{$for} with code <b>{$invite->code}</b>. Email it when you’re ready.");
    }

    /** Email the code to the address the host enters (the invitee's own by default). */
    public function send(Request $request, Invite $invite)
    {
        if ($invite->is_registered) {
            return response()->json(['message' => 'This code has already been used to register.'], 422);
        }
        $to = $request->validate(
            ['email' => ['required', 'email', 'max:190']],
            ['email.required' => 'Enter the email address to send the code to.'],
            ['email' => 'email address']
        )['email'];

        $again = $invite->emailed_at !== null;
        if (! $this->email($invite, $to)) {
            return response()->json(['message' => 'The email couldn’t be sent. Check the mail settings and try again.'], 500);
        }

        return response()->json([
            'message' => 'Invitation '.($again ? 'resent' : 'emailed').' to <b>'.e($to).'</b>.',
            'when' => 'Emailed '.$invite->emailed_at->format('j M').' to '.$to,
            'email' => $to,
        ]);
    }

    /** Step 1 of the bulk upload: read and check the file, keep the good rows until Import. */
    public function check(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:xlsx,xls,csv,txt'],
        ], ['file.mimes' => 'Upload the template as an Excel (.xlsx, .xls) or CSV file.', 'file.max' => 'That file is over 5 MB.'], ['file' => 'file']);

        try {
            $rows = InviteImport::read($request->file('file'));
        } catch (\Throwable $e) {
            Log::warning('Host bulk upload could not be read: '.$e->getMessage());

            return response()->json(['message' => 'That file could not be read. Save it as .xlsx or .csv from the template and try again.'], 422);
        }

        if (isset($rows['error'])) {
            return response()->json(['message' => $rows['error']], 422);
        }
        if ($rows === []) {
            return response()->json(['message' => 'The file has no guests in it. Add one guest per row under the heading row.'], 422);
        }
        if (count($rows) > InviteImport::MAX_ROWS) {
            return response()->json(['message' => 'That file has '.count($rows).' guests. Upload at most '.InviteImport::MAX_ROWS.' at a time.'], 422);
        }

        [$valid, $problems] = InviteImport::check($rows);
        $token = Str::random(32);
        $request->session()->put('host_invite_import', $problems ? null : ['token' => $token, 'rows' => $valid]);

        return response()->json([
            'name' => $request->file('file')->getClientOriginalName(),
            'total' => count($rows),
            'ready' => count($valid),
            'problems' => collect($problems)->map(fn ($p, $row) => ['row' => $row, 'name' => $p['name'], 'messages' => $p['messages']])->values(),
            'token' => $problems ? null : $token,
        ]);
    }

    /** Step 2 of the bulk upload: create (and optionally email) the rows checked in step 1. */
    public function import(Request $request)
    {
        $pending = $request->session()->pull('host_invite_import');
        if (! $pending || ! hash_equals($pending['token'], (string) $request->input('token'))) {
            return response()->json(['message' => 'Upload the file again: the check has expired.'], 422);
        }

        $invites = InviteImport::create($pending['rows']);
        $count = count($invites);
        $noun = $count === 1 ? 'invitation' : 'invitations';

        if ($request->boolean('email')) {
            $failed = InviteImport::email($invites);
            if ($failed) {
                return $this->done("<b>{$count} {$noun} imported.</b> ".($count - $failed)." emailed; {$failed} couldn’t be sent and are under Not sent.", 'error', 'not_sent');
            }

            return $this->done("<b>{$count} {$noun} imported and emailed.</b>", 'success', 'emailed');
        }

        return $this->done("<b>{$count} {$noun} imported.</b> They’re under Not sent: email or print them from the list.", 'success', 'not_sent');
    }

    private function email(Invite $invite, ?string $to = null): bool
    {
        $to = $to ?: $invite->email;
        try {
            Mail::to($to, strcasecmp($to, (string) $invite->email) === 0 ? $invite->full_name : null)->send(new InvitationMail($invite));
        } catch (\Throwable $e) {
            Log::error('Invitation email failed for invite '.$invite->id.': '.$e->getMessage());

            return false;
        }
        $invite->forceFill(['emailed_at' => now(), 'email_count' => $invite->email_count + 1, 'sent_to' => strtolower($to)])->save();

        return true;
    }

    /** JSON for the page script: reload the list (filtered to show the result) and show the message. */
    private function done(string $html, string $kind = 'success', string $status = 'all')
    {
        session()->flash('host_toast', ['html' => $html, 'kind' => $kind]);

        return response()->json(['redirect' => route('host.invites', $status === 'all' ? [] : ['status' => $status])]);
    }
}

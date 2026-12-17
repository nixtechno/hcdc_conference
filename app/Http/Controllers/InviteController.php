<?php

namespace App\Http\Controllers;

use App\Mail\InvitationMail;
use App\Models\Invite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * bcommz → Invitations. Staff enter a guest's details and pick their pass type; the invite gets a
 * unique registration code. From the list an invite can be printed as a letter or emailed. The
 * older bulk access codes (CodeController) are untouched and still work.
 */
class InviteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:invite-manage']);
    }

    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $type = $request->query('type', '');

        $invites = Invite::query()
            ->with('creator:id,name')
            ->search($request->query('q'))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($status === 'registered', fn ($q) => $q->whereNotNull('registered_at'))
            ->when($status === 'emailed', fn ($q) => $q->whereNull('registered_at')->whereNotNull('emailed_at'))
            ->when($status === 'not_sent', fn ($q) => $q->whereNull('registered_at')->whereNull('emailed_at'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'all' => Invite::count(),
            'registered' => Invite::whereNotNull('registered_at')->count(),
            'emailed' => Invite::whereNull('registered_at')->whereNotNull('emailed_at')->count(),
            'not_sent' => Invite::whereNull('registered_at')->whereNull('emailed_at')->count(),
        ];

        return view('invites.index', compact('invites', 'counts', 'status', 'type'));
    }

    public function create()
    {
        return view('invites.form', ['invite' => new Invite(['type' => 'Delegate', 'location' => 'Nigeria'])]);
    }

    public function store(Request $request)
    {
        $invite = new Invite($this->validated($request));
        $invite->code = Invite::generateCode();
        $invite->create_user_id = Auth::id();
        $invite->save();

        $message = 'Invitation created for '.$invite->full_name.' with code '.$invite->code.'.';

        if ($request->input('then') === 'email') {
            return $this->sendAndRedirect($invite, $message);
        }

        return redirect()->route('invites.show', $invite)->with('success', $message);
    }

    public function show(Invite $invite)
    {
        $invite->load('creator:id,name', 'profile');

        return view('invites.show', compact('invite'));
    }

    public function edit(Invite $invite)
    {
        if ($invite->is_registered) {
            return redirect()->route('invites.show', $invite)->with('error', 'This guest has registered, so the invitation can no longer be edited.');
        }

        return view('invites.form', compact('invite'));
    }

    public function update(Request $request, Invite $invite)
    {
        if ($invite->is_registered) {
            return redirect()->route('invites.show', $invite)->with('error', 'This guest has registered, so the invitation can no longer be edited.');
        }

        $invite->update($this->validated($request));

        return redirect()->route('invites.show', $invite)->with('success', 'Invitation updated. The code stays the same.');
    }

    public function destroy(Invite $invite)
    {
        if ($invite->is_registered) {
            return back()->with('error', 'This guest has registered, so the invitation can’t be deleted.');
        }

        $invite->delete();

        return redirect()->route('invites.index')->with('success', 'Invitation for '.$invite->full_name.' deleted. Its code no longer works.');
    }

    /** Printable A4 letter. */
    public function letter(Invite $invite)
    {
        $invite->forceFill(['printed_at' => now()])->save();

        return view('invites.letter', compact('invite'));
    }

    /** The invitation email as the guest will see it (shown in a frame on the invite page). */
    public function preview(Invite $invite)
    {
        $mail = (new InvitationMail($invite))->build();

        return view($mail->view, $mail->buildViewData());
    }

    public function send(Invite $invite)
    {
        if ($invite->is_registered) {
            return back()->with('error', 'This guest has already registered.');
        }

        return $this->sendAndRedirect($invite);
    }

    private function sendAndRedirect(Invite $invite, string $prefix = '')
    {
        try {
            Mail::to($invite->email, $invite->full_name)->send(new InvitationMail($invite));
        } catch (\Throwable $e) {
            Log::error('Invitation email failed for invite '.$invite->id.': '.$e->getMessage());

            return redirect()->route('invites.show', $invite)
                ->with('error', trim($prefix.' The email could not be sent. Check the mail settings and try again.'));
        }

        $invite->forceFill(['emailed_at' => now(), 'email_count' => $invite->email_count + 1])->save();

        return redirect()->route('invites.show', $invite)
            ->with('success', trim($prefix.' Invitation emailed to '.$invite->email.'.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(Invite::TYPES)],
            'title' => ['nullable', 'string', 'max:20'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'contactnumber' => ['nullable', 'string', 'max:40'],
            'position' => ['nullable', 'string', 'max:190'],
            'organisation' => ['nullable', 'string', 'max:190'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'firstname' => 'first name', 'lastname' => 'last name', 'contactnumber' => 'phone number',
            'position' => 'designation', 'location' => 'country', 'type' => 'pass type',
        ]);
    }
}

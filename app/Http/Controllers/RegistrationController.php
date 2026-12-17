<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationConfirmedMail;
use App\Models\Invite;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * /registration: the guest enters the code from their invitation, confirms the prefilled details,
 * and gets a profile whose tracking code is the invitation code (what the confirmation QR code
 * holds and badge printing looks up). Older bulk access codes still go through the code pages.
 */
class RegistrationController extends Controller
{
    public function show(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));

        // Just registered: show the confirmation once.
        if ($done = Invite::find(session('registered_invite'))) {
            return view('site.registration', ['state' => 'done', 'invite' => $done, 'code' => $done->code]);
        }

        if ($code === '') {
            return view('site.registration', ['state' => 'enter', 'invite' => null, 'code' => '']);
        }

        $invite = Invite::findByCode($code);

        if (! $invite) {
            // A bulk access code from the older flow: send it to the page that handles those.
            if (DB::table('codes')->where('generated_code', $code)->exists()) {
                return redirect('codeCheck');
            }

            return view('site.registration', ['state' => 'enter', 'invite' => null, 'code' => $code, 'notFound' => true]);
        }

        return view('site.registration', [
            'state' => $invite->is_registered ? 'used' : 'details',
            'invite' => $invite,
            'code' => $invite->code,
        ]);
    }

    public function store(Request $request)
    {
        $invite = Invite::findByCode($request->input('code'));

        if (! $invite) {
            return redirect()->route('registration')->with('error', 'That registration code wasn’t recognised. Please enter it again.');
        }
        if ($invite->is_registered) {
            return redirect()->route('registration', ['code' => $invite->code]);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:20'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'position' => ['nullable', 'string', 'max:190'],
            'organisation' => ['nullable', 'string', 'max:190'],
            'location' => ['nullable', Rule::in(['Nigeria'])],
            'state' => ['nullable', Rule::in(Invite::NIGERIAN_STATES)],
            'address' => ['nullable', 'string', 'max:190'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Please confirm that these details are correct.',
        ], [
            'firstname' => 'first name', 'lastname' => 'last name', 'position' => 'designation',
            'location' => 'country',
        ]);
        unset($data['consent']);

        DB::transaction(function () use ($invite, $data) {
            // Lock the row so a double submit can't create two profiles.
            $invite = Invite::whereKey($invite->id)->lockForUpdate()->first();
            if ($invite->is_registered) {
                return;
            }

            $profile = new Profile();
            foreach ($data as $field => $value) {
                $profile->{$field} = $value;
            }
            $profile->type = strtolower($invite->type);
            $profile->tracking_code = $invite->code;
            // The form no longer asks for these; keep what staff entered on the invite.
            $profile->contactnumber = $invite->contactnumber;
            $profile->city = $invite->city;
            $profile->badge_count = 0;
            $profile->approval = 1;
            $profile->save();

            $invite->fill($data);
            $invite->registered_at = now();
            $invite->profile_id = $profile->id;
            $invite->save();
        });

        $invite->refresh();

        try {
            Mail::to($invite->email, $invite->full_name)->send(new RegistrationConfirmedMail($invite));
        } catch (\Throwable $e) {
            Log::error('Registration confirmation email failed for invite '.$invite->id.': '.$e->getMessage());
        }

        return redirect()->route('registration')->with('registered_invite', $invite->id);
    }
}

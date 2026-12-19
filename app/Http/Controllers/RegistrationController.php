<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationConfirmedMail;
use App\Models\Invite;
use App\Support\Captcha;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * /registration: the guest enters the code from their invitation, confirms the prefilled details,
 * and gets a profile whose tracking code is the invitation code (what the confirmation QR code
 * holds and badge printing looks up). Older bulk access codes still go through the code pages.
 *
 * A typed code goes through check() first, which has the reCAPTCHA, so codes can't be guessed by
 * a script. The link in the invitation email is signed (signedLink) and skips that step. Either
 * way the checked code is kept in the session, and /registration?code=… only opens the details
 * step for that code.
 */
class RegistrationController extends Controller
{
    private const CHECKED = 'registration_code_checked';

    /** The registration link for an invitation email: opens the details step without the check. */
    public static function signedLink(Invite $invite): string
    {
        return url(URL::signedRoute('registration', ['code' => $invite->code], null, false));
    }

    /** The code form (landing page and the registration page): code + reCAPTCHA. */
    public function check(Request $request)
    {
        $request->validate(
            ['code' => ['required', 'string', 'max:40']] + Captcha::rules(),
            ['code.required' => 'Enter the registration code from your invitation.'] + Captcha::messages()
        );
        $code = strtoupper(preg_replace('/\s+/', '', (string) $request->input('code')));
        if (preg_match('/^HCDC-?([A-Z0-9]{5})$/', $code, $m)) {
            $code = 'HCDC-'.$m[1]; // typed without the dash
        }
        $invite = Invite::findByCode($code);

        if ($invite) {
            $request->session()->put(self::CHECKED, $invite->code);
            $next = route('registration', ['code' => $invite->code]);
        } elseif ($this->isLegacyCode($code)) {
            $next = url('codeCheck');
        } else {
            throw ValidationException::withMessages(['code' => 'We couldn’t find that code. Check your invitation and try again.']);
        }

        return $request->expectsJson() ? response()->json(['redirect' => $next]) : redirect($next);
    }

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

        // The invitation email's signed link: trust the code, then continue on the plain URL.
        if ($request->hasValidSignature(false)) {
            $request->session()->put(self::CHECKED, $code);

            return redirect()->route('registration', ['code' => $code]);
        }

        // A typed or edited URL: the code has to go through the check (with the reCAPTCHA) first.
        // Nothing here says whether the code exists.
        if (Captcha::enabled() && $request->session()->get(self::CHECKED) !== $code) {
            return view('site.registration', ['state' => 'enter', 'invite' => null, 'code' => $code]);
        }

        $invite = Invite::findByCode($code);

        if (! $invite) {
            // A bulk access code from the older flow: send it to the page that handles those.
            if ($this->isLegacyCode($code)) {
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
            $request->session()->put(self::CHECKED, $invite->code);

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
        ] + Captcha::rules(), [
            'consent.accepted' => 'Please confirm that these details are correct.',
        ] + Captcha::messages(), [
            'firstname' => 'first name', 'lastname' => 'last name', 'position' => 'designation',
            'location' => 'country',
        ]);
        unset($data['consent'], $data[Captcha::FIELD]);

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

    private function isLegacyCode(string $code): bool
    {
        return Schema::hasTable('codes') && DB::table('codes')->where('generated_code', $code)->exists();
    }
}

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
 * /registration: the guest enters the code from their invitation and fills in one form per pass the
 * code carries (their own, prefilled, plus any colleagues'). Each person gets a profile and their own
 * confirmation email with a badge QR code: the invitee's tracking code is the invitation code, the
 * others get new codes. Older bulk access codes still go through the code pages.
 *
 * A typed code goes through check() first, which has the reCAPTCHA, so codes can't be guessed by
 * a script. The link in the invitation email is signed (signedLink) and skips that step. Either
 * way the checked code is kept in the session, and /registration?code=… only opens the details
 * step for that code.
 */
class RegistrationController extends Controller
{
    private const CHECKED = 'registration_code_checked';

    /** Fields each person fills in, with the names validation messages use. */
    private const FIELD_NAMES = [
        'title' => 'title', 'firstname' => 'first name', 'lastname' => 'last name', 'gender' => 'gender',
        'email' => 'email address', 'position' => 'designation', 'organisation' => 'organisation',
        'location' => 'country', 'state' => 'state', 'address' => 'street address',
        'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook',
    ];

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

        $passes = $invite->pass_list;
        $count = count($passes);
        $rules = ['people' => ['required', 'array', 'size:'.$count]];
        $names = [];
        foreach (array_keys($passes) as $i) {
            $rules += [
                "people.$i.title" => ['required', 'string', 'max:20'],
                "people.$i.firstname" => ['required', 'string', 'max:100'],
                "people.$i.lastname" => ['required', 'string', 'max:100'],
                "people.$i.gender" => ['required', Rule::in(Invite::GENDERS)],
                "people.$i.email" => ['required', 'email', 'max:190'],
                "people.$i.position" => ['required', 'string', 'max:190'],
                "people.$i.organisation" => ['required', 'string', 'max:190'],
                "people.$i.location" => ['required', Rule::in(['Nigeria'])],
                "people.$i.state" => ['required', Rule::in(Invite::NIGERIAN_STATES)],
                "people.$i.address" => ['nullable', 'string', 'max:190'],
                "people.$i.twitter" => ['nullable', 'string', 'max:190'],
                "people.$i.linkedin" => ['nullable', 'string', 'max:190'],
                "people.$i.facebook" => ['nullable', 'string', 'max:190'],
            ];
            foreach (self::FIELD_NAMES as $field => $label) {
                $names["people.$i.$field"] = $label;
            }
        }
        $data = $request->validate($rules + [
            'consent' => ['accepted'],
            'terms' => ['accepted'],
        ] + Captcha::rules(), [
            'consent.accepted' => $count > 1 ? 'Please confirm that these details are correct.' : 'Please confirm that your details are correct.',
            'terms.accepted' => 'Please accept the terms and conditions and the data protection policy.',
        ] + Captcha::messages(), $names);
        $people = array_values(array_map(fn ($person) => array_intersect_key($person, self::FIELD_NAMES), $data['people']));

        $profiles = DB::transaction(function () use ($invite, $people, $passes) {
            // Lock the row so a double submit can't create the profiles twice.
            $invite = Invite::whereKey($invite->id)->lockForUpdate()->first();
            if ($invite->is_registered) {
                return [];
            }

            $profiles = [];
            foreach ($people as $i => $person) {
                $profile = new Profile();
                foreach ($person as $field => $value) {
                    $profile->{$field} = $value;
                }
                $profile->type = strtolower($passes[$i]);
                // The invitee keeps the invitation code; everyone else gets a badge code of their own.
                $profile->tracking_code = $i === 0 ? $invite->code : Invite::generateCode();
                $profile->invite_id = $invite->id;
                // The form doesn't ask for a phone number (or city); keep what staff entered on the invite.
                $profile->contactnumber = $invite->people[$i]['contactnumber'] ?? null;
                if ($i === 0) {
                    $profile->city = $invite->city;
                }
                $profile->badge_count = 0;
                $profile->approval = 1;
                $profile->save();
                $profiles[] = $profile;
            }

            $invite->fill(array_intersect_key($people[0], array_flip($invite->getFillable())));
            $invite->registered_at = now();
            $invite->profile_id = $profiles[0]->id;
            $invite->save();

            return $profiles;
        });

        foreach ($profiles as $profile) {
            try {
                Mail::to($profile->email, trim($profile->firstname.' '.$profile->lastname))->send(new RegistrationConfirmedMail($profile));
            } catch (\Throwable $e) {
                Log::error('Registration confirmation email failed for profile '.$profile->id.': '.$e->getMessage());
            }
        }

        return redirect()->route('registration')->with('registered_invite', $invite->id);
    }

    private function isLegacyCode(string $code): bool
    {
        return Schema::hasTable('codes') && DB::table('codes')->where('generated_code', $code)->exists();
    }
}

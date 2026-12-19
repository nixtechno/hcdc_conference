<?php

namespace App\Http\Controllers;

use App\Models\StandAllocation;
use App\Mail\StandClaimedMail;
use App\Support\Captcha;
use App\Support\ExhibitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * The exhibitor portal's front door (/exhibitor-portal). Claim: an exhibitor enters the claim code
 * the host admin emailed them, confirms their details, and the stand is theirs. Sign in: email plus
 * that same code, then the exhibitor app (ExhibitorAppController). Sign-in and the claim-code step
 * have reCAPTCHA (App\Support\Captcha).
 */
class ExhibitorPortalController extends Controller
{
    public const SESSION_KEY = ExhibitorSession::SESSION_KEY;

    private const CLAIM_KEY = 'exhibitor_claim_checked';

    private const MAX_ATTEMPTS = 8;

    public function show(Request $request)
    {
        if (ExhibitorSession::current($request)) {
            return redirect()->route('exhibitor.app.home');
        }

        return view('site.exhibitor-signin', [
            'claimFirst' => $request->query('tab') === 'claim',
            'prefillCode' => StandAllocation::normaliseCode($request->query('code')),
        ]);
    }

    /** Claim step 1: is this a claim code that hasn't been used? */
    public function check(Request $request)
    {
        $request->validate(['claim_code' => ['required', 'string', 'max:20']] + Captcha::rules(), ['claim_code.required' => 'Enter the claim code from the exhibition team.'] + Captcha::messages());
        $allocation = $this->allocationForCode($request);
        // Step 2 only accepts a code that passed this step (and its robot check) in this session.
        $request->session()->put(self::CLAIM_KEY, $allocation->id);

        return response()->json([
            'stand' => $allocation->stand,
            'label' => $allocation->label,
            'code' => $allocation->claim_code,
            'company' => $allocation->company,
            'contact_name' => $allocation->contact_name,
            'phone' => $allocation->phone,
            'email' => $allocation->email,
        ]);
    }

    /** Claim step 2: confirm the details and claim the stand. */
    public function claim(Request $request)
    {
        $data = $request->validate([
            'claim_code' => ['required', 'string', 'max:20'],
            'company' => ['required', 'string', 'max:190'],
            'contact_name' => ['required', 'string', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:190'],
            'terms' => ['accepted'],
        ], ['terms.accepted' => 'Please accept the terms and conditions and the data protection policy.'], ['contact_name' => 'contact person']);
        unset($data['terms']);
        $allocation = $this->allocationForCode($request);
        if ((int) $request->session()->get(self::CLAIM_KEY) !== $allocation->id) {
            throw ValidationException::withMessages(['claim_code' => 'Enter your claim code again to continue.']);
        }
        $request->session()->forget(self::CLAIM_KEY);

        $allocation->fill(collect($data)->except('claim_code')->all());
        $allocation->status = StandAllocation::CLAIMED;
        $allocation->claimed_at = now();
        $allocation->save();

        try {
            Mail::to($allocation->email, $allocation->contact_name)->send(new StandClaimedMail($allocation));
        } catch (\Throwable $e) {
            Log::error('Stand claimed email failed for stand '.$allocation->stand.': '.$e->getMessage());
        }

        return response()->json(['stand' => $allocation->stand, 'company' => $allocation->company, 'email' => $allocation->email]);
    }

    public function login(Request $request)
    {
        $request->validate(['email' => ['required', 'email'], 'access_code' => ['required', 'string', 'max:20']] + Captcha::rules(), Captcha::messages());

        $key = 'exhibitor-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages(['access_code' => 'Too many attempts. Wait a few minutes and try again.']);
        }

        $allocation = StandAllocation::findByCode($request->input('access_code'));
        $matches = $allocation && strcasecmp($allocation->email, trim($request->input('email'))) === 0;
        if (! $matches) {
            RateLimiter::hit($key, 600);
            throw ValidationException::withMessages(['access_code' => 'That email and access code don’t match. Use the email you claimed the stand with.']);
        }
        if (! $allocation->is_claimed) {
            throw ValidationException::withMessages(['access_code' => 'This stand hasn’t been claimed yet. Claim it first with this code.']);
        }
        RateLimiter::clear($key);

        ExhibitorSession::start($request, $allocation);
        $allocation->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'stand' => $allocation->stand, 'label' => $allocation->label, 'company' => $allocation->company, 'email' => $allocation->email,
            'redirect' => route('exhibitor.app.home'),
        ]);
    }

    public function logout(Request $request)
    {
        ExhibitorSession::end($request);

        return redirect()->route('exhibitor.portal');
    }

    private function allocationForCode(Request $request): StandAllocation
    {
        $key = 'exhibitor-claim:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages(['claim_code' => 'Too many attempts. Wait a few minutes and try again.']);
        }

        $allocation = StandAllocation::findByCode($request->input('claim_code'));
        if (! $allocation) {
            RateLimiter::hit($key, 600);
            throw ValidationException::withMessages(['claim_code' => 'We don’t recognise that code. Check the email from the exhibition team.']);
        }
        if ($allocation->is_claimed) {
            throw ValidationException::withMessages(['claim_code' => 'This stand has already been claimed. Sign in with your email and this code instead.']);
        }

        return $allocation;
    }
}

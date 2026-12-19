<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Sign-in for the host admin (/host/login). Uses the same staff accounts as bcommz; only accounts
 * that can manage invitations, the exhibition or speakers get in. reCAPTCHA (App\Support\Captcha)
 * is required whenever its keys are set, as on the bcommz sign-in.
 */
class AuthController extends Controller
{
    public const PERMISSIONS = ['invite-manage', 'exhibition-manage', 'speaker-manage'];

    private const MAX_ATTEMPTS = 5;

    public function show(Request $request)
    {
        if ($request->user() && self::canUse($request->user())) {
            return redirect(self::home($request->user()));
        }

        return view('host.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']] + Captcha::rules(), Captcha::messages());

        $key = 'host-login:'.Str::lower($request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            throw ValidationException::withMessages(['email' => "Too many attempts. Try again in {$minutes} ".Str::plural('minute', $minutes).'.']);
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key, 300);
            throw ValidationException::withMessages(['email' => 'That email and password don’t match an admin account.']);
        }
        RateLimiter::clear($key);

        if (! self::canUse(Auth::user())) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages(['email' => 'This account can’t use the host admin. Ask an administrator for access.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(self::home(Auth::user()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('host.login')->with('status', 'You’re signed out.');
    }

    public static function canUse($user): bool
    {
        return $user && collect(self::PERMISSIONS)->contains(fn ($p) => $user->can($p));
    }

    public static function home($user): string
    {
        if ($user->can('invite-manage')) {
            return route('host.invites');
        }

        return $user->can('exhibition-manage') ? route('host.stands') : route('host.speakers');
    }
}

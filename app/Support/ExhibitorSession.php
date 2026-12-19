<?php

namespace App\Support;

use App\Models\StandAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Who is signed in to the exhibitor portal. The session holds the stand allocation id; a 30-day
 * cookie (encrypted by Laravel) brings the exhibitor back without signing in again, as the
 * installed app promises. The cookie is tied to the stand's access code, so releasing the stand
 * or issuing a new code signs every phone out.
 */
class ExhibitorSession
{
    public const SESSION_KEY = 'exhibitor_allocation_id';

    public const COOKIE = 'hcdc_exhibitor';

    private const COOKIE_MINUTES = 60 * 24 * 30;

    public static function current(Request $request): ?StandAllocation
    {
        $id = $request->session()->get(self::SESSION_KEY);
        $allocation = $id ? StandAllocation::find($id) : self::fromCookie($request);

        if (! $allocation || ! $allocation->is_claimed) {
            if ($id) {
                $request->session()->forget(self::SESSION_KEY); // released by the host since
            }

            return null;
        }
        if (! $id) {
            $request->session()->put(self::SESSION_KEY, $allocation->id);
        }

        return $allocation;
    }

    public static function start(Request $request, StandAllocation $allocation): void
    {
        $request->session()->regenerate();
        $request->session()->put(self::SESSION_KEY, $allocation->id);
        Cookie::queue(self::COOKIE, $allocation->id.'|'.self::fingerprint($allocation), self::COOKIE_MINUTES, null, null, $request->isSecure(), true, false, 'lax');
    }

    public static function end(Request $request): void
    {
        $request->session()->forget(self::SESSION_KEY);
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(self::COOKIE));
    }

    private static function fromCookie(Request $request): ?StandAllocation
    {
        $value = (string) $request->cookie(self::COOKIE);
        if (! preg_match('/^(\d+)\|([a-f0-9]{64})$/', $value, $m)) {
            return null;
        }
        $allocation = StandAllocation::find((int) $m[1]);

        return $allocation && hash_equals(self::fingerprint($allocation), $m[2]) ? $allocation : null;
    }

    private static function fingerprint(StandAllocation $allocation): string
    {
        return hash_hmac('sha256', $allocation->id.'|'.$allocation->claim_code, (string) config('app.key'));
    }
}

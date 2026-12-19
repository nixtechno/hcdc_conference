<?php

namespace App\Http\Controllers;

use App\Models\ExhibitorScan;
use App\Models\Profile;
use App\Models\StandAllocation;
use App\Support\ExhibitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * The exhibitor app (/exhibitor-portal/…): a phone-first PWA for a signed-in exhibitor. Home,
 * Visitors (badges they scanned, with notes, contact cards and a CSV export), Scan (camera; scans
 * made with no signal are queued on the phone and posted here later), Booth (profile, logo and
 * photos) and Account. The web app manifest and service worker are served from here too, so the
 * worker's scope covers the whole portal.
 */
class ExhibitorAppController extends Controller
{
    /** Unknown badges allowed per stand in 10 minutes, so contact details can't be fished for by guessing codes. */
    private const MAX_UNKNOWN = 20;

    private const MEDIA_DISK = 'local';

    public function __construct()
    {
        $this->middleware(function (Request $request, $next) {
            $allocation = ExhibitorSession::current($request);
            if (! $allocation) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Your session has ended. Sign in again.', 'signedOut' => true], 401);
                }

                return redirect()->route('exhibitor.portal');
            }
            $request->attributes->set('allocation', $allocation);

            return $next($request);
        })->except(['manifest', 'worker']);
    }

    private function allocation(Request $request): StandAllocation
    {
        return $request->attributes->get('allocation');
    }

    // ------------------------------------------------------------------ pages

    public function home(Request $request)
    {
        $allocation = $this->allocation($request);
        $scans = $allocation->scans();

        return view('exhibitor.home', [
            'a' => $allocation,
            'total' => (clone $scans)->count(),
            'today' => (clone $scans)->whereDate('scanned_at', today())->count(),
            'recent' => (clone $scans)->with('profile')->orderByDesc('scanned_at')->orderByDesc('id')->limit(4)->get(),
        ]);
    }

    public function visitors(Request $request)
    {
        $allocation = $this->allocation($request);
        $q = trim((string) $request->query('q'));
        $days = $allocation->scans()->whereNotNull('scanned_at')->orderBy('scanned_at')->pluck('scanned_at')
            ->map(fn ($at) => $at->toDateString())->unique()->values();
        $day = $days->contains($request->query('day')) ? $request->query('day') : '';

        $scans = $allocation->scans()->with('profile')->search($q)
            ->when($day !== '', fn ($query) => $query->whereDate('scanned_at', $day))
            ->orderByDesc('scanned_at')->orderByDesc('id')->get();

        return view('exhibitor.visitors', [
            'a' => $allocation,
            'groups' => $scans->groupBy(fn ($s) => optional($s->scanned_at)->toDateString()),
            'total' => $allocation->scans()->count(),
            'today' => $allocation->scans()->whereDate('scanned_at', today())->count(),
            'days' => $days,
            'day' => $day,
            'q' => $q,
        ]);
    }

    public function visitor(Request $request, ExhibitorScan $scan)
    {
        $this->own($request, $scan);

        return view('exhibitor.visitor', ['a' => $this->allocation($request), 'scan' => $scan->load('profile')]);
    }

    public function scanner(Request $request)
    {
        $allocation = $this->allocation($request);

        return view('exhibitor.scan', ['a' => $allocation, 'total' => $allocation->scans()->count()]);
    }

    public function booth(Request $request)
    {
        return view('exhibitor.booth', ['a' => $this->allocation($request)]);
    }

    public function editBooth(Request $request)
    {
        return view('exhibitor.booth-edit', ['a' => $this->allocation($request)]);
    }

    public function account(Request $request)
    {
        return view('exhibitor.account', ['a' => $this->allocation($request), 'help' => config('hcdc.exhibition_contact_email')]);
    }

    public function install(Request $request)
    {
        return view('exhibitor.install', ['a' => $this->allocation($request)]);
    }

    /** A fresh CSRF token for the phone's sync after a long time offline. */
    public function session(Request $request)
    {
        return response()->json(['token' => csrf_token(), 'stand' => $this->allocation($request)->stand]);
    }

    // ------------------------------------------------------------------ scans

    /**
     * Save a scanned badge. Scanning someone already on the list returns their first scan. Phones
     * send client_id with scans they queued offline, so a retried sync is harmless.
     */
    public function storeScan(Request $request)
    {
        $allocation = $this->allocation($request);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:200'],
            'client_id' => ['nullable', 'string', 'max:64'],
            'scanned_at' => ['nullable', 'date'],
        ]);

        $limiter = 'exhibitor-unknown-badge:'.$allocation->id;
        if (RateLimiter::tooManyAttempts($limiter, self::MAX_UNKNOWN)) {
            throw ValidationException::withMessages(['code' => 'Too many unrecognised badges. Wait a few minutes, then scan again.']);
        }

        $code = self::badgeCode($data['code']);
        $profile = $code ? Profile::where('tracking_code', $code)->first() : null;
        if (! $profile) {
            RateLimiter::hit($limiter, 600);
            throw ValidationException::withMessages(['code' => 'This badge isn’t recognised. Ask the visitor to check in at accreditation.']);
        }

        $existing = $allocation->scans()->where('profile_id', $profile->id)->first();
        if ($existing) {
            return response()->json(['status' => 'already', 'scan' => $existing->summary(), 'count' => $allocation->scans()->count()]);
        }

        $scan = $allocation->scans()->create([
            'profile_id' => $profile->id,
            'badge_code' => $code,
            'client_id' => $data['client_id'] ?? null,
            'scanned_at' => self::scanTime($data['scanned_at'] ?? null),
        ]);

        return response()->json(['status' => 'saved', 'scan' => $scan->summary(), 'count' => $allocation->scans()->count()]);
    }

    public function note(Request $request, ExhibitorScan $scan)
    {
        $this->own($request, $scan);
        $data = $request->validate(['note' => ['nullable', 'string', 'max:2000']]);
        $scan->update(['note' => trim((string) ($data['note'] ?? '')) ?: null]);

        return response()->json(['ok' => true, 'message' => 'Note saved']);
    }

    /** A contact card the phone can add to its address book. */
    public function contact(Request $request, ExhibitorScan $scan)
    {
        $this->own($request, $scan);
        $p = $scan->profile;
        $esc = fn ($v) => str_replace(["\\", ';', ',', "\n"], ['\\\\', '\;', '\,', '\n'], (string) $v);
        $lines = array_filter([
            'BEGIN:VCARD', 'VERSION:3.0',
            'N:'.$esc(optional($p)->lastname).';'.$esc(optional($p)->firstname).';;'.$esc(optional($p)->title).';',
            'FN:'.$esc($scan->visitor_name),
            optional($p)->organisation ? 'ORG:'.$esc($p->organisation) : null,
            optional($p)->position ? 'TITLE:'.$esc($p->position) : null,
            optional($p)->email ? 'EMAIL;TYPE=INTERNET:'.$esc($p->email) : null,
            optional($p)->contactnumber ? 'TEL;TYPE=CELL:'.$esc($p->contactnumber) : null,
            'NOTE:'.$esc(trim('Met at HCDC 2027, stand '.$this->allocation($request)->stand.'. '.$scan->note)),
            'END:VCARD',
        ]);

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.Str::slug($scan->visitor_name ?: 'visitor').'.vcf"',
        ]);
    }

    public function export(Request $request)
    {
        $allocation = $this->allocation($request);
        $filename = 'hcdc-2027-stand-'.strtolower($allocation->stand).'-visitors.csv';

        return response()->streamDownload(function () use ($allocation) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Scanned', 'Title', 'First name', 'Last name', 'Organisation', 'Designation', 'Email', 'Phone', 'Note']);
            $allocation->scans()->with('profile')->orderBy('scanned_at')->chunk(200, function ($scans) use ($out) {
                foreach ($scans as $s) {
                    $p = $s->profile;
                    $row = [optional($s->scanned_at)->format('Y-m-d H:i'), optional($p)->title, optional($p)->firstname, optional($p)->lastname,
                        optional($p)->organisation, optional($p)->position, optional($p)->email, optional($p)->contactnumber, $s->note];
                    fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'".$v : (string) $v, $row));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ------------------------------------------------------------------ booth

    public function updateBooth(Request $request)
    {
        $allocation = $this->allocation($request);
        $data = $request->validate([
            'company' => ['required', 'string', 'max:190'],
            'website' => ['nullable', 'string', 'max:190'],
            'about' => ['nullable', 'string', 'max:2000', function ($attribute, $value, $fail) {
                if (str_word_count((string) $value) > StandAllocation::ABOUT_WORDS) {
                    $fail('Keep "About your company" to '.StandAllocation::ABOUT_WORDS.' words.');
                }
            }],
            'booth_contact_name' => ['nullable', 'string', 'max:190'],
            'booth_contact_role' => ['nullable', 'string', 'max:190'],
            'booth_contact_email' => ['nullable', 'email', 'max:190'],
            'booth_contact_phone' => ['nullable', 'string', 'max:40'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'logo.image' => 'The logo must be a JPG, PNG or WebP image.',
            'logo.max' => 'The logo must be under 4 MB.',
        ], ['company' => 'company name', 'booth_contact_name' => 'contact person', 'booth_contact_email' => 'contact email', 'booth_contact_phone' => 'phone']);

        if (! empty($data['website']) && ! preg_match('#^https?://#i', $data['website'])) {
            $data['website'] = 'https://'.$data['website'];
        }
        if ($request->hasFile('logo')) {
            $old = $allocation->logo_path;
            $allocation->logo_path = $request->file('logo')->store($this->mediaFolder($allocation), self::MEDIA_DISK);
            if ($old) {
                Storage::disk(self::MEDIA_DISK)->delete($old);
            }
        }
        $allocation->forceFill(collect($data)->only(StandAllocation::BOOTH_FIELDS)->all())->save();

        return redirect()->route('exhibitor.app.booth')->with('app_toast', 'Booth profile saved');
    }

    public function addPhoto(Request $request)
    {
        $allocation = $this->allocation($request);
        $photos = $allocation->photos ?: [];
        if (count($photos) >= StandAllocation::MAX_PHOTOS) {
            return back()->with('app_toast', 'You already have '.StandAllocation::MAX_PHOTOS.' photos. Remove one to add another.');
        }
        $request->validate(['photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144']], [
            'photo.required' => 'Choose a photo to add.',
            'photo.image' => 'Photos must be JPG, PNG or WebP images.',
            'photo.max' => 'Each photo must be under 6 MB.',
        ]);
        $photos[] = $request->file('photo')->store($this->mediaFolder($allocation), self::MEDIA_DISK);
        $allocation->forceFill(['photos' => array_values($photos)])->save();

        return redirect()->route('exhibitor.app.booth')->with('app_toast', 'Photo added');
    }

    public function removePhoto(Request $request, int $index)
    {
        $allocation = $this->allocation($request);
        $photos = $allocation->photos ?: [];
        abort_unless(isset($photos[$index]), 404);
        Storage::disk(self::MEDIA_DISK)->delete($photos[$index]);
        unset($photos[$index]);
        $allocation->forceFill(['photos' => array_values($photos)])->save();

        return redirect()->route('exhibitor.app.booth')->with('app_toast', 'Photo removed');
    }

    /** The exhibitor's own logo and photos (kept off the public web folder). */
    public function media(Request $request, string $file)
    {
        $allocation = $this->allocation($request);
        $path = $this->mediaFolder($allocation).'/'.basename($file);
        $owned = $path === $allocation->logo_path || in_array($path, $allocation->photos ?: [], true);
        abort_unless($owned && Storage::disk(self::MEDIA_DISK)->exists($path), 404);

        return Storage::disk(self::MEDIA_DISK)->response($path, null, ['Cache-Control' => 'private, max-age=86400']);
    }

    // ------------------------------------------------------------------ PWA plumbing

    public function manifest()
    {
        $icon = fn ($file, $size, $purpose = 'any') => ['src' => asset('assets/exhibitor-app/'.$file), 'sizes' => $size, 'type' => 'image/png', 'purpose' => $purpose];

        return response()->json([
            'name' => 'HCDC 2027 Exhibitor',
            'short_name' => 'HCDC Exhibitor',
            'description' => 'Scan visitor badges and manage your stand at the HCDC 2027 exhibition.',
            'id' => '/exhibitor-portal',
            'start_url' => '/exhibitor-portal/home',
            'scope' => '/exhibitor-portal',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#ffffff',
            'theme_color' => '#0d3f33',
            'icons' => [
                $icon('exhibitor-app-192.png', '192x192'),
                $icon('exhibitor-app-512.png', '512x512'),
                $icon('exhibitor-app-maskable-512.png', '512x512', 'maskable'),
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }

    public function worker()
    {
        $source = file_get_contents(resource_path('exhibitor-app/sw.js'));
        $version = substr(sha1($source.self::assetVersion()), 0, 12);

        return response(str_replace('__VERSION__', $version, $source), 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Service-Worker-Allowed' => '/exhibitor-portal',
            'Cache-Control' => 'no-cache',
        ]);
    }

    /** Changes whenever the app's CSS or JS changes, so the worker refreshes its cached copies. */
    public static function assetVersion(): string
    {
        $files = ['assets/css/exhibitor-app.css', 'assets/js/exhibitor-app.js', 'assets/js/exhibitor-scan.js'];

        return (string) array_sum(array_map(fn ($f) => is_file(public_path($f)) ? filemtime(public_path($f)) : 0, $files));
    }

    // ------------------------------------------------------------------ helpers

    /** The code on an HCDC badge or confirmation QR (an invitation code), from whatever the camera read. */
    public static function badgeCode(string $raw): ?string
    {
        $raw = strtoupper(trim($raw));
        if (preg_match('/HCDC-?([A-Z0-9]{4,10})/', $raw, $m)) {
            return 'HCDC-'.$m[1];
        }

        return null;
    }

    private static function scanTime(?string $value): Carbon
    {
        $now = now();
        if (! $value) {
            return $now;
        }
        $at = Carbon::parse($value)->setTimezone($now->getTimezone());

        // A phone with a wrong clock shouldn't put a scan in the future or before the queue could have started.
        return $at->greaterThan($now) || $at->lessThan($now->copy()->subDays(7)) ? $now : $at;
    }

    private function own(Request $request, ExhibitorScan $scan): void
    {
        abort_unless((int) $scan->stand_allocation_id === (int) $this->allocation($request)->id, 404);
    }

    private function mediaFolder(StandAllocation $allocation): string
    {
        return 'exhibitor-booths/'.$allocation->id;
    }
}

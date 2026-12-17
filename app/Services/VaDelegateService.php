<?php

namespace App\Services;

use App\Constants\DelegateStatus;
use App\Events\VaDelegateStatusChanged;
use App\Models\VaAttendance;
use App\Models\VaCertificate;
use App\Models\VaDelegate;
use App\Models\VaDelegateLog;
use App\Models\VaEvent;
use App\Models\VaSetting;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class VaDelegateService
{
    public const PROFILE_TYPE = 'VIRTUAL ATTENDEE';

    protected ?array $eligibilityPolicy = null;

    // ── Status transition ──────────────────────────────────────────────────────

    public function transition(VaDelegate $delegate, string $newStatus, array $details = []): VaDelegate
    {
        if (!in_array($newStatus, DelegateStatus::all())) {
            throw new \Exception("Invalid attendee status: {$newStatus}");
        }

        $oldStatus = $delegate->status;

        DB::transaction(function () use ($delegate, $newStatus, $oldStatus, $details) {
            $delegate->update(['status' => $newStatus]);

            VaDelegateLog::create([
                'va_delegate_id' => $delegate->id,
                'admin_user_id'  => Auth::id(),
                'action'         => $this->actionFromStatus($newStatus),
                'details'        => array_merge($details, [
                    'previous_status' => $oldStatus,
                    'new_status'      => $newStatus,
                ]),
            ]);

            event(new VaDelegateStatusChanged($delegate, $oldStatus, $newStatus));
        });

        return $delegate->fresh();
    }

    protected function actionFromStatus(string $status): string
    {
        return match ($status) {
            DelegateStatus::VERIFIED  => 'email_verified',
            DelegateStatus::PAID      => 'payment_confirmed',
            DelegateStatus::ACTIVE    => 'delegate_activated',
            DelegateStatus::COMPLETED => 'event_completed',
            default                   => 'status_updated',
        };
    }

    // ── Registration ───────────────────────────────────────────────────────────

    public function register(array $data, VaEvent $event): VaDelegate
    {
        $initials = $this->initials($data['name']);
        $verificationToken = Str::random(40);

        return VaDelegate::create([
            'va_event_id'              => $event->id,
            'name'                     => $data['name'],
            'email'                    => strtolower(trim($data['email'])),
            'phone'                    => $data['phone'] ?? null,
            'password'                 => bcrypt($data['password']),
            'company'                  => $data['company'] ?? null,
            'job_title'                => $data['job_title'] ?? null,
            'avatar_initials'          => $initials,
            'status'                   => DelegateStatus::PENDING,
            'email_verification_token' => $verificationToken,
        ]);
    }

    // ── Bcommz profile provisioning ───────────────────────────────────────────

    public function syncVirtualAttendeeProfile(Profile $profile, bool $adminOverride = false): ?VaDelegate
    {
        if (!$adminOverride && !$this->profileIsEligible($profile)) {
            return null;
        }

        if (!Schema::hasTable('va_delegates') || !$profile->email) {
            return null;
        }

        $email = strtolower(trim($profile->email));
        $event = VaEvent::current();
        $hasProfileLink = Schema::hasColumn('va_delegates', 'profile_id');

        return DB::transaction(function () use ($profile, $email, $event, $hasProfileLink, $adminOverride) {
            $delegate = VaDelegate::query()
                ->when(
                    $hasProfileLink,
                    fn($query) => $query->where('profile_id', $profile->id)
                        ->orWhere('email', $email),
                    fn($query) => $query->where('email', $email)
                )
                ->first();

            $name = trim(implode(' ', array_filter([$profile->firstname, $profile->lastname])));
            $name = $name ?: $email;

            $attributes = [
                'va_event_id'       => $event?->id ?: $delegate?->va_event_id,
                'name'              => $name,
                'email'             => $email,
                'phone'             => $profile->contactnumber,
                'company'           => $profile->organisation,
                'job_title'         => $profile->position,
                'avatar_initials'   => $this->initials($name),
                'role'              => 'delegate',
                'verified'          => true,
                'paid'              => true,
                'paid_at'           => $delegate?->paid_at ?: now(),
                'status'            => $delegate && in_array($delegate->status, [
                    DelegateStatus::ACTIVE,
                    DelegateStatus::COMPLETED,
                ], true) ? $delegate->status : DelegateStatus::PAID,
                'payment_reference' => $delegate?->payment_reference ?: "BCOMMZ-PROFILE-{$profile->id}",
                'qr_code'           => $delegate?->qr_code ?: $this->profileQrCode($profile, $email),
            ];

            if ($hasProfileLink) {
                $attributes['profile_id'] = $profile->id;
            }

            if ($delegate) {
                $delegate->update($attributes);
            } else {
                $delegate = VaDelegate::create(array_merge($attributes, [
                    'password' => Hash::make(Str::random(48)),
                ]));
            }

            VaDelegateLog::create([
                'va_delegate_id' => $delegate->id,
                'admin_user_id'  => Auth::id(),
                'action'         => $adminOverride ? 'profile_added_by_admin' : 'profile_synced',
                'details'        => [
                    'profile_id' => $profile->id,
                    'source'     => $adminOverride ? 'virtual_attendance_admin' : 'bcommz_profiles',
                ],
            ]);

            return $delegate->fresh();
        });
    }

    public function isVirtualAttendeeType(?string $type): bool
    {
        $normalized = $this->normalizeProfileType($type);
        $selectedTypes = $this->selectedProfileTypes();

        return in_array($normalized, $selectedTypes, true);
    }

    public function profileIsEligible(Profile $profile): bool
    {
        if (!$this->isVirtualAttendeeType($profile->type)) {
            return false;
        }

        if (!Schema::getFacadeApplication() || !Schema::hasTable('va_settings')) {
            return true;
        }

        $projectId = $this->eligibilityPolicy()['selected_project_id'];

        return !$projectId || (string) $profile->project_id === (string) $projectId;
    }

    public function selectedProfileTypes(): array
    {
        return $this->eligibilityPolicy()['profile_types'];
    }

    private function normalizeProfileType(?string $type): string
    {
        return strtoupper(trim(preg_replace('/[\s_-]+/', ' ', (string) $type)));
    }

    private function eligibilityPolicy(): array
    {
        if ($this->eligibilityPolicy !== null) {
            return $this->eligibilityPolicy;
        }

        if (!Schema::getFacadeApplication() || !Schema::hasTable('va_settings')) {
            return $this->eligibilityPolicy = [
                'selected_project_id' => null,
                'profile_types' => [self::PROFILE_TYPE],
            ];
        }

        $settings = VaSetting::current();
        $types = $settings->profile_types ?: [self::PROFILE_TYPE];

        return $this->eligibilityPolicy = [
            'selected_project_id' => $settings->selected_project_id,
            'profile_types' => array_values(array_unique(array_filter(array_map(
                fn($type) => $this->normalizeProfileType($type),
                $types
            )))),
        ];
    }

    // ── Email verification ─────────────────────────────────────────────────────

    public function verifyEmail(string $token): VaDelegate
    {
        $delegate = VaDelegate::where('email_verification_token', $token)
            ->where('verified', false)
            ->firstOrFail();

        DB::transaction(function () use ($delegate) {
            $delegate->update([
                'verified'                 => true,
                'email_verification_token' => null,
            ]);

            VaDelegateLog::create([
                'va_delegate_id' => $delegate->id,
                'action'         => 'email_verified',
                'details'        => ['email' => $delegate->email],
            ]);

            event(new VaDelegateStatusChanged($delegate, $delegate->status, DelegateStatus::VERIFIED));

            $delegate->update(['status' => DelegateStatus::VERIFIED]);
        });

        return $delegate->fresh();
    }

    // ── Payment confirmation ───────────────────────────────────────────────────

    public function confirmPayment(VaDelegate $delegate, string $paymentReference): VaDelegate
    {
        DB::transaction(function () use ($delegate, $paymentReference) {
            $qrCode = $this->generateQrCode($delegate);

            $delegate->update([
                'paid'              => true,
                'paid_at'           => now(),
                'payment_reference' => $paymentReference,
                'qr_code'           => $qrCode,
            ]);

            VaDelegateLog::create([
                'va_delegate_id' => $delegate->id,
                'action'         => 'payment_confirmed',
                'details'        => ['reference' => $paymentReference, 'qr_code' => $qrCode],
            ]);

            event(new VaDelegateStatusChanged($delegate, $delegate->status, DelegateStatus::PAID));

            $delegate->update(['status' => DelegateStatus::PAID]);
        });

        return $delegate->fresh();
    }

    // ── Session attendance ─────────────────────────────────────────────────────

    public function joinSession(VaDelegate $delegate, int $sessionId): VaAttendance
    {
        $existing = VaAttendance::where('va_delegate_id', $delegate->id)
            ->where('va_session_id', $sessionId)
            ->whereNull('left_at')
            ->first();

        if ($existing) {
            return $existing;
        }

        return VaAttendance::create([
            'va_delegate_id' => $delegate->id,
            'va_session_id'  => $sessionId,
            'joined_at'      => now(),
        ]);
    }

    public function leaveSession(VaDelegate $delegate, int $sessionId): ?VaAttendance
    {
        $attendance = VaAttendance::where('va_delegate_id', $delegate->id)
            ->where('va_session_id', $sessionId)
            ->whereNull('left_at')
            ->first();

        if (!$attendance) {
            return null;
        }

        $minutes = (int) now()->diffInMinutes($attendance->joined_at);
        $attendance->update(['left_at' => now(), 'duration_minutes' => $minutes]);

        return $attendance->fresh();
    }

    // ── Certificate issuance ───────────────────────────────────────────────────

    public function issueCertificate(VaDelegate $delegate, VaEvent $event): VaCertificate
    {
        $sessionsAttended = VaAttendance::where('va_delegate_id', $delegate->id)
            ->whereHas('session', fn($q) => $q->where('va_event_id', $event->id))
            ->count();

        $credentialId = $this->generateCredentialId($delegate, $event);

        return VaCertificate::updateOrCreate(
            ['va_delegate_id' => $delegate->id, 'va_event_id' => $event->id],
            [
                'delegate_name'    => $delegate->name,
                'event_title'      => $event->title,
                'sessions_attended' => $sessionsAttended,
                'issued_at'        => now(),
                'credential_id'    => $credentialId,
            ]
        );
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function initials(string $name): string
    {
        $parts = explode(' ', trim($name));
        $initials = strtoupper(substr($parts[0], 0, 1));
        if (isset($parts[1])) {
            $initials .= strtoupper(substr($parts[1], 0, 1));
        }
        return $initials;
    }

    private function generateQrCode(VaDelegate $delegate): string
    {
        $tag = strtoupper(substr(preg_replace('/\s+/', '', $delegate->name), 0, 6));
        $rand = strtoupper(Str::random(4));
        return "DP-QR-{$tag}-{$delegate->id}-{$rand}";
    }

    private function profileQrCode(Profile $profile, string $email): string
    {
        $checksum = strtoupper(substr(hash('sha256', "{$profile->id}|{$email}"), 0, 8));

        return "VA-PROFILE-{$profile->id}-{$checksum}";
    }

    private function generateCredentialId(VaDelegate $delegate, VaEvent $event): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $event->title), 0, 6));
        $year   = now()->year;
        $initials = $this->initials($delegate->name);
        $rand   = strtoupper(Str::random(4));
        return "{$prefix}-{$year}-{$initials}-{$rand}";
    }
}

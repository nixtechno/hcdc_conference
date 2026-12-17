<?php

namespace App\Constants;

class DelegateStatus
{
    const PENDING   = 'pending';    // registered, email not verified
    const VERIFIED  = 'verified';   // email confirmed, awaiting payment
    const PAID      = 'paid';       // payment confirmed, portal access unlocked
    const ACTIVE    = 'active';     // currently attending event
    const COMPLETED = 'completed';  // event ended, certificate eligible

    public static function all(): array
    {
        return [
            self::PENDING,
            self::VERIFIED,
            self::PAID,
            self::ACTIVE,
            self::COMPLETED,
        ];
    }

    public static function label(string $status): string
    {
        return match ($status) {
            self::PENDING   => 'Pending Verification',
            self::VERIFIED  => 'Verified — Awaiting Payment',
            self::PAID      => 'Paid — Portal Access',
            self::ACTIVE    => 'Active Attendee',
            self::COMPLETED => 'Completed',
            default         => ucfirst($status),
        };
    }
}

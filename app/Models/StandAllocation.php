<?php

namespace App\Models;

use App\Support\Exhibition;
use Illuminate\Database\Eloquent\Model;

/**
 * An allocated exhibition stand. "sent": the claim code has been emailed and not used yet.
 * "claimed": the exhibitor entered the code on the exhibitor portal; from then on the code is
 * their access code (with their email). A stand with no allocation is available.
 */
class StandAllocation extends Model
{
    public const SENT = 'sent';
    public const CLAIMED = 'claimed';

    /** Same alphabet as invitation codes: no 0/O or 1/I/L. */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = ['stand', 'stand_request_id', 'company', 'contact_name', 'email', 'phone', 'rate'];

    /** Booth profile fields the exhibitor edits in the exhibitor app. */
    public const BOOTH_FIELDS = ['company', 'website', 'about', 'booth_contact_name', 'booth_contact_role', 'booth_contact_email', 'booth_contact_phone'];

    public const MAX_PHOTOS = 6;

    public const ABOUT_WORDS = 60;

    protected $attributes = ['status' => self::SENT];

    protected $casts = [
        'code_sent_at' => 'datetime',
        'claimed_at' => 'datetime',
        'last_login_at' => 'datetime',
        'photos' => 'array',
    ];

    public static function generateCode(): string
    {
        do {
            $code = 'EXH-';
            for ($i = 0; $i < 6; $i++) {
                $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
        } while (self::where('claim_code', $code)->exists());

        return $code;
    }

    /** Accepts the code with or without the EXH- prefix, any case, stray spaces. */
    public static function normaliseCode(?string $code): string
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $code));
        if (substr($code, 0, 3) === 'EXH') {
            $code = substr($code, 3);
        }

        return $code === '' ? '' : 'EXH-'.$code;
    }

    public static function findByCode(?string $code): ?self
    {
        $code = self::normaliseCode($code);

        return $code === '' ? null : self::where('claim_code', $code)->first();
    }

    public function scans()
    {
        return $this->hasMany(ExhibitorScan::class);
    }

    public function request()
    {
        return $this->belongsTo(StandRequest::class, 'stand_request_id');
    }

    public function getLabelAttribute(): string
    {
        return Exhibition::label($this->stand);
    }

    public function getIsClaimedAttribute(): bool
    {
        return $this->status === self::CLAIMED;
    }
}

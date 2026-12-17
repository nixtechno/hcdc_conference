<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Invite extends Model
{
    /** Pass types an invite can carry. Stored on the profile in lower case, as the older flow does. */
    public const TYPES = ['Delegate', 'VIP', 'Speaker', 'Exhibitor', 'Media', 'Guest', 'Diplomat', 'Visitor'];

    /** The 36 states and the FCT, for the registration form's State list. */
    public const NIGERIAN_STATES = [
        'Abia',
        'Adamawa',
        'Akwa Ibom',
        'Anambra',
        'Bauchi',
        'Bayelsa',
        'Benue',
        'Borno',
        'Cross River',
        'Delta',
        'Ebonyi',
        'Edo',
        'Ekiti',
        'Enugu',
        'Federal Capital Territory',
        'Gombe',
        'Imo',
        'Jigawa',
        'Kaduna',
        'Kano',
        'Katsina',
        'Kebbi',
        'Kogi',
        'Kwara',
        'Lagos',
        'Nasarawa',
        'Niger',
        'Ogun',
        'Ondo',
        'Osun',
        'Oyo',
        'Plateau',
        'Rivers',
        'Sokoto',
        'Taraba',
        'Yobe',
        'Zamfara',
    ];

    /** Characters for codes: no 0/O or 1/I/L, so codes read back clearly from print. */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'type', 'title', 'firstname', 'lastname', 'email', 'contactnumber', 'position', 'organisation',
        'address', 'city', 'state', 'location', 'note',
    ];

    protected $casts = [
        'emailed_at' => 'datetime',
        'printed_at' => 'datetime',
        'registered_at' => 'datetime',
    ];

    public static function generateCode(): string
    {
        do {
            $code = 'HCDC-';
            for ($i = 0; $i < 5; $i++) {
                $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
        } while (
            self::where('code', $code)->exists()
            || DB::table('profiles')->where('tracking_code', $code)->exists()
            || DB::table('codes')->where('generated_code', $code)->exists()
        );

        return $code;
    }

    public static function findByCode(?string $code): ?self
    {
        $code = strtoupper(trim((string) $code));

        return $code === '' ? null : self::where('code', $code)->first();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'create_user_id');
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([$this->title, $this->firstname, $this->lastname])));
    }

    public function getIsRegisteredAttribute(): bool
    {
        return $this->registered_at !== null;
    }

    /** Registered, Emailed or Not sent: the stage shown in the list. */
    public function getStatusAttribute(): string
    {
        if ($this->registered_at) {
            return 'Registered';
        }

        return $this->emailed_at ? 'Emailed' : 'Not sent';
    }

    public function scopeSearch($query, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('code', 'like', $like)
                ->orWhere('firstname', 'like', $like)
                ->orWhere('lastname', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('organisation', 'like', $like);
        });
    }
}

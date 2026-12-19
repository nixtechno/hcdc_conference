<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class Invite extends Model
{
    /** Pass types an invite can carry. Stored on the profile in lower case, as the older flow does. */
    public const TYPES = ['Delegate', 'VIP', 'Speaker', 'Exhibitor', 'Media', 'Guest', 'Diplomat', 'Visitor'];

    /** Most people one code can register, the invitee included. */
    public const MAX_PASSES = 25;

    /** What the host fills in for each extra person on a group invitation. */
    public const GUEST_FIELDS = ['type', 'title', 'firstname', 'lastname', 'email', 'contactnumber', 'position', 'organisation'];

    public const GENDERS = ['Male', 'Female'];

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

    /** Validation rules for an invite's fields, shared by the single form and the bulk upload. */
    public static function rules(): array
    {
        return [
            'type' => ['required', Rule::in(self::TYPES)],
            'title' => ['nullable', 'string', 'max:20'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'contactnumber' => ['nullable', 'string', 'max:40'],
            'position' => ['nullable', 'string', 'max:190'],
            'organisation' => ['nullable', 'string', 'max:190'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
            // Other people registering with the same code, each with their own pass type.
            'guests' => ['nullable', 'array', 'max:'.(self::MAX_PASSES - 1)],
            'guests.*.type' => ['required', Rule::in(self::TYPES)],
            'guests.*.title' => ['nullable', 'string', 'max:20'],
            'guests.*.firstname' => ['required', 'string', 'max:100'],
            'guests.*.lastname' => ['required', 'string', 'max:100'],
            'guests.*.email' => ['required', 'email', 'max:190', 'distinct:ignore_case', 'different:email'],
            'guests.*.contactnumber' => ['nullable', 'string', 'max:40'],
            'guests.*.position' => ['nullable', 'string', 'max:190'],
            'guests.*.organisation' => ['nullable', 'string', 'max:190'],
        ];
    }

    public static function attributeNames(): array
    {
        return [
            'firstname' => 'first name', 'lastname' => 'last name', 'contactnumber' => 'phone number',
            'position' => 'designation', 'location' => 'country', 'type' => 'pass type',
            'guests.*.type' => 'pass type', 'guests.*.firstname' => 'first name', 'guests.*.lastname' => 'last name',
            'guests.*.email' => 'email address', 'guests.*.contactnumber' => 'phone number', 'guests.*.position' => 'designation',
            'guests.*.organisation' => 'organisation',
        ];
    }

    /** Characters for codes: no 0/O or 1/I/L, so codes read back clearly from print. */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'type', 'title', 'firstname', 'lastname', 'email', 'contactnumber', 'position', 'organisation',
        'address', 'city', 'state', 'location', 'note',
    ];

    protected $casts = [
        'guests' => 'array',
        'emailed_at' => 'datetime',
        'printed_at' => 'datetime',
        'registered_at' => 'datetime',
    ];

    /** Saves the other people on this code (rows of GUEST_FIELDS), dropping empty fields. */
    public function setGuests(?array $guests): void
    {
        $rows = [];
        foreach (array_values($guests ?: []) as $guest) {
            $row = [];
            foreach (self::GUEST_FIELDS as $field) {
                $value = trim((string) ($guest[$field] ?? ''));
                if ($value !== '') {
                    $row[$field] = $field === 'email' ? strtolower($value) : $value;
                }
            }
            if ($row) {
                $rows[] = $row;
            }
        }
        $this->guests = $rows ?: null;
    }

    /** Everyone this code registers, the invitee first, as rows of GUEST_FIELDS. */
    public function getPeopleAttribute(): array
    {
        $lead = [];
        foreach (self::GUEST_FIELDS as $field) {
            $lead[$field] = $this->{$field};
        }
        $guests = is_array($this->guests) ? array_values($this->guests) : [];

        return array_merge([$lead], array_map(fn ($g) => array_merge(array_fill_keys(self::GUEST_FIELDS, null), $g), $guests));
    }

    /** Every pass this code registers, in order; the first is the invitee's own. */
    public function getPassListAttribute(): array
    {
        return array_column($this->people, 'type');
    }

    /** "1 VIP, 2 Delegate" */
    public function getPassSummaryAttribute(): string
    {
        return collect(array_count_values($this->pass_list))
            ->map(fn ($n, $type) => $n.' '.$type)->implode(', ');
    }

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

    /** Everyone registered with this code (the invitee and any colleagues). */
    public function profiles()
    {
        return $this->hasMany(Profile::class, 'invite_id');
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A visitor badge scanned at a stand in the exhibitor app. The visitor's details come from their profile. */
class ExhibitorScan extends Model
{
    protected $fillable = ['stand_allocation_id', 'profile_id', 'badge_code', 'client_id', 'scanned_at', 'note'];

    protected $casts = ['scanned_at' => 'datetime'];

    public function profile()
    {
        return $this->belongsTo(Profile::class)->withTrashed();
    }

    public function allocation()
    {
        return $this->belongsTo(StandAllocation::class, 'stand_allocation_id');
    }

    public function getVisitorNameAttribute(): string
    {
        $p = $this->profile;

        return $p ? trim(implode(' ', array_filter([$p->title, $p->firstname, $p->lastname]))) : $this->badge_code;
    }

    /** What the app shows right after a scan. */
    public function summary(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->visitor_name,
            'organisation' => (string) optional($this->profile)->organisation,
            'position' => (string) optional($this->profile)->position,
            'time' => optional($this->scanned_at)->format('H:i'),
            'url' => route('exhibitor.app.visitor', $this),
        ];
    }

    public function scopeSearch($query, string $q)
    {
        if ($q === '') {
            return $query;
        }

        return $query->whereHas('profile', function ($p) use ($q) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
            $p->where(function ($w) use ($like) {
                $w->where('firstname', 'like', $like)->orWhere('lastname', 'like', $like)
                    ->orWhere('organisation', 'like', $like)->orWhere('email', 'like', $like);
            });
        });
    }
}

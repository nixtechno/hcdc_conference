<?php

namespace App\Models;

use App\Support\SpeakerProgramme;
use Illuminate\Database\Eloquent\Model;

/** An application to speak, from the public speaker form. Reviewed on the host admin's Speakers page. */
class SpeakerApplication extends Model
{
    protected $fillable = [
        'title', 'firstname', 'lastname', 'email', 'contactnumber', 'organisation', 'position', 'location',
        'track', 'format', 'talk_title', 'abstract', 'bio', 'linkedin', 'twitter', 'facebook',
    ];

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([$this->title, $this->firstname, $this->lastname])));
    }

    public function getTrackNameAttribute(): string
    {
        return SpeakerProgramme::trackName($this->track);
    }

    public function scopeSearch($query, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('firstname', 'like', $like)
                ->orWhere('lastname', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('organisation', 'like', $like)
                ->orWhere('talk_title', 'like', $like);
        });
    }
}

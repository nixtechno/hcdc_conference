<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaSession extends Model
{
    protected $table = 'va_sessions';

    protected $fillable = [
        'va_event_id', 'title', 'speaker', 'speaker_title', 'speaker_avatar',
        'description', 'youtube_id', 'date', 'start_time', 'end_time',
        'status', 'track', 'tags',
    ];

    protected $casts = [
        'tags' => 'array',
        'date' => 'date',
    ];

    public function event()
    {
        return $this->belongsTo(VaEvent::class, 'va_event_id');
    }

    public function questions()
    {
        return $this->hasMany(VaQuestion::class, 'va_session_id');
    }

    public function polls()
    {
        return $this->hasMany(VaPoll::class, 'va_session_id');
    }

    public function attendances()
    {
        return $this->hasMany(VaAttendance::class, 'va_session_id');
    }
}

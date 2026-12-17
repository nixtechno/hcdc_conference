<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaPoll extends Model
{
    protected $table = 'va_polls';

    protected $fillable = ['va_session_id', 'question', 'ends_at', 'status'];

    protected $casts = [
        'ends_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(VaSession::class, 'va_session_id');
    }

    public function options()
    {
        return $this->hasMany(VaPollOption::class, 'va_poll_id');
    }

    public function votes()
    {
        return $this->hasMany(VaPollVote::class, 'va_poll_id');
    }
}

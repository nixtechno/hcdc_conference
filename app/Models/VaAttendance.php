<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaAttendance extends Model
{
    protected $table = 'va_attendances';

    protected $fillable = [
        'va_delegate_id', 'va_session_id',
        'joined_at', 'left_at', 'duration_minutes',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at'   => 'datetime',
    ];

    public function delegate()
    {
        return $this->belongsTo(VaDelegate::class, 'va_delegate_id');
    }

    public function session()
    {
        return $this->belongsTo(VaSession::class, 'va_session_id');
    }
}

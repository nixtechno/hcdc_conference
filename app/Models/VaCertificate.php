<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaCertificate extends Model
{
    protected $table = 'va_certificates';

    protected $fillable = [
        'va_delegate_id', 'va_event_id', 'delegate_name',
        'event_title', 'sessions_attended', 'issued_at', 'credential_id',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function delegate()
    {
        return $this->belongsTo(VaDelegate::class, 'va_delegate_id');
    }

    public function event()
    {
        return $this->belongsTo(VaEvent::class, 'va_event_id');
    }
}

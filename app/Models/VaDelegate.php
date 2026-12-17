<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class VaDelegate extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'va_delegates';

    protected $fillable = [
        'profile_id', 'va_event_id', 'name', 'email', 'phone', 'password',
        'status', 'verified', 'paid', 'paid_at', 'qr_code',
        'role', 'company', 'job_title', 'avatar_initials',
        'email_verification_token', 'payment_reference',
    ];

    protected $hidden = ['password', 'email_verification_token'];

    protected $casts = [
        'verified' => 'boolean',
        'paid'     => 'boolean',
        'paid_at'  => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(VaEvent::class, 'va_event_id');
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function questions()
    {
        return $this->hasMany(VaQuestion::class, 'va_delegate_id');
    }

    public function pollVotes()
    {
        return $this->hasMany(VaPollVote::class, 'va_delegate_id');
    }

    public function attendances()
    {
        return $this->hasMany(VaAttendance::class, 'va_delegate_id');
    }

    public function certificate()
    {
        return $this->hasOne(VaCertificate::class, 'va_delegate_id');
    }

    public function logs()
    {
        return $this->hasMany(VaDelegateLog::class, 'va_delegate_id');
    }
}

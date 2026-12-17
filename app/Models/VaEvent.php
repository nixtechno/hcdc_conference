<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaEvent extends Model
{
    protected $table = 'va_events';

    protected $fillable = [
        'title', 'tagline', 'description', 'cover_image',
        'start_date', 'end_date', 'status', 'location',
        'organizer', 'ticket_price', 'currency', 'tags',
    ];

    protected $casts = [
        'tags'       => 'array',
        'start_date' => 'date',
        'end_date'   => 'date',
        'ticket_price' => 'decimal:2',
    ];

    public function sessions()
    {
        return $this->hasMany(VaSession::class, 'va_event_id');
    }

    public function delegates()
    {
        return $this->hasMany(VaDelegate::class, 'va_event_id');
    }

    public function certificates()
    {
        return $this->hasMany(VaCertificate::class, 'va_event_id');
    }

    public static function current(): ?self
    {
        return static::where('status', 'live')->latest()->first()
            ?? static::latest()->first();
    }
}

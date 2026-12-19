<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A stand request from the form on the public exhibition page (/exhibit). */
class StandRequest extends Model
{
    public const NEW = 'new';
    public const ALLOCATED = 'allocated';
    public const DECLINED = 'declined';

    protected $fillable = ['company', 'contact_name', 'email', 'phone', 'sector', 'preferred_stand', 'requirements'];

    protected $attributes = ['status' => self::NEW];

    protected $casts = ['decided_at' => 'datetime'];

    public function allocation()
    {
        return $this->hasOne(StandAllocation::class);
    }
}

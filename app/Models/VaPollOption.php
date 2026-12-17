<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaPollOption extends Model
{
    protected $table = 'va_poll_options';

    protected $fillable = ['va_poll_id', 'label', 'votes'];

    public function poll()
    {
        return $this->belongsTo(VaPoll::class, 'va_poll_id');
    }

    public function votes()
    {
        return $this->hasMany(VaPollVote::class, 'va_poll_option_id');
    }
}

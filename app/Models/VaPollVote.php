<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaPollVote extends Model
{
    protected $table = 'va_poll_votes';

    protected $fillable = ['va_poll_id', 'va_poll_option_id', 'va_delegate_id'];

    public function poll()
    {
        return $this->belongsTo(VaPoll::class, 'va_poll_id');
    }

    public function option()
    {
        return $this->belongsTo(VaPollOption::class, 'va_poll_option_id');
    }

    public function delegate()
    {
        return $this->belongsTo(VaDelegate::class, 'va_delegate_id');
    }
}

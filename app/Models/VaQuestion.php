<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaQuestion extends Model
{
    protected $table = 'va_questions';

    protected $fillable = [
        'va_session_id', 'va_delegate_id', 'delegate_name',
        'body', 'upvotes', 'is_answered',
    ];

    protected $casts = [
        'is_answered' => 'boolean',
        'upvotes'     => 'integer',
    ];

    public function session()
    {
        return $this->belongsTo(VaSession::class, 'va_session_id');
    }

    public function delegate()
    {
        return $this->belongsTo(VaDelegate::class, 'va_delegate_id');
    }
}

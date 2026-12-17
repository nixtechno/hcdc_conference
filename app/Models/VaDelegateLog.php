<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaDelegateLog extends Model
{
    protected $table = 'va_delegate_logs';

    protected $fillable = ['va_delegate_id', 'admin_user_id', 'action', 'details'];

    protected $casts = [
        'details' => 'array',
    ];

    public function delegate()
    {
        return $this->belongsTo(VaDelegate::class, 'va_delegate_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }
}

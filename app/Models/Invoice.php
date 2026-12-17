<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'profile_id', 'amount', 'status', 'update_user_id', 'description',
    ];
}

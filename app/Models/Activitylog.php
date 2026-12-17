<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activitylog extends Model
{
    protected $fillable = [
        'activity', 'user_id'
    ];
    protected $dates = ['deleted_at'];
}

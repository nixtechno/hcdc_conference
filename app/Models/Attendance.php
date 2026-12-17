<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'badge_to_profile_id', 'create_user_id', 'update_user_id', 'created_at', 'updated_at'
    ];
    protected $dates = ['deleted_at'];
}

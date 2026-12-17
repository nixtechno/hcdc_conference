<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge_to_profile extends Model
{
    protected $fillable = [
        'badge_id', 'profile_id', 'project_id', 'user_id'
    ];
    protected $dates = ['deleted_at'];
}

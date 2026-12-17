<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event_profile extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'event_id', 'title', 'firstname', 'lastname', 'email', 'position', 'organisation', 'type', 'contactnumber', 'profile_id', 'project_id',
    ];
}

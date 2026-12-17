<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Temp_profile extends Model
{
    protected $fillable = [
        'title', 'status','firstname', 'lastname', 'email', 'type', 'organisation', 'position',
        'contactnumber', 'location','badge_count','approval','tracking_code','twitter','facebook','linkedin','bio','abstractq','project_id','sponsor_id',
    ];
}

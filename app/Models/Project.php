<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // use HasFactory;
    protected $fillable = [
        'name', 'short_name', 'event_start', 'event_end', 'venue', 'location', 'passport',
        'description', 'eventcode', 'create_user_id', 'update_user_id'
    ];
    protected $dates = ['deleted_at'];
}

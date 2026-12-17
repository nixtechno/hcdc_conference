<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyEvents extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title', 'description', 'date_event', 'profile_id', 'time'
    ];
}

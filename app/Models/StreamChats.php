<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StreamChats extends Model
{
    use HasFactory;
    protected $fillable = [
        'sender_id','firstname','lastname','video_id', 'message'
    ];
}

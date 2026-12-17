<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaLanding extends Model
{
    protected $table = 'agenda_landing';

    protected $fillable = [
        'day', 'start_time', 'end_time', 'image', 'speaker_name',
        'session_name', 'session_description', 'placement',
    ];
}

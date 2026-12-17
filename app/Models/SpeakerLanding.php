<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpeakerLanding extends Model
{
    protected $table = 'speaker_landing';

    protected $fillable = [
        'image', 'name', 'designation', 'organization', 'placement',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delegates_event extends Model
{
    protected $fillable = [
        'ncdmb', 'nnpc', 'dpr', 'profile_id',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    protected $fillable = [
        'generated_code', 'qty', 'status', 'type', 'description',
    ];
}

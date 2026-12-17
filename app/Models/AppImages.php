<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppImages extends Model
{
    use HasFactory;
    protected $table = 'app_images';
    
    protected $fillable = [
        'title', 'url'
    ];
}

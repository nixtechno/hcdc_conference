<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyContacts extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'profile_id', 'contact_id'
    ];
}

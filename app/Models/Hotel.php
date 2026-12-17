<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'hotel_name', 'address', 'contact_person', 'contact_person_mobile', 'project_id', 'create_user_id', 'created_at'
    ];
    protected $dates = ['deleted_at'];
}

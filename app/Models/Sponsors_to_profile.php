<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sponsors_to_profile extends Model
{
    protected $fillable = [
    'sponsor_id', 'profile_id'
    ];
    public function profile()
    {
        return $this->belongsTo('App\Profile', 'profile_id');
    }
    public function sponsor()
    {
        return $this->belongsTo('App\Sponsor', 'sponsor_id');
    }
    protected $dates = ['deleted_at'];
}

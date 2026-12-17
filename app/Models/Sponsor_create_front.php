<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Sponsor_create_front extends Model
{
    // use SoftDeletes;
    // protected $dates = ['deleted_at'];
    protected $fillable = [
        'sponsor_id', 'generated_code', 'agreement', 'vip', 'exhibitor', 'speaker',
        'delegate', 'media', 'visitor','company_logo','company_profile','ceo_bio',
        'advert_design','currency','evidence_payment','video_update','create_user_id'
    ];
}

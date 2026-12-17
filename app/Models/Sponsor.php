<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sponsor extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'company_name', 'short_name', 'company_description', 'category', 'address', 'cphone_number', 'cperson', 'sphone_number', 'sperson','trash',
        'create_user_id', 'update_user_id'
    ];
}

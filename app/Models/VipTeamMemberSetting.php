<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipTeamMemberSetting extends Model
{
    protected $fillable = [
        'user_id',
        'is_team_lead',
        'app_capabilities',
    ];

    protected $casts = [
        'is_team_lead' => 'boolean',
        'app_capabilities' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

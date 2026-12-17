<?php

namespace App\Models;

use App\Constants\VipStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VipSetting extends Model
{
    protected $fillable = [
        'selected_project_id',
        'guest_profile_types',
        'timeline_checklist',
    ];

    protected $casts = [
        'guest_profile_types' => 'array',
        'timeline_checklist' => 'array',
    ];

    public static function current(): self
    {
        return DB::transaction(function () {
            $setting = static::lockForUpdate()->first();
            if (!$setting) {
                $setting = static::create([
                    'guest_profile_types' => ['VIP', 'VVIP', 'DELEGATE', 'GUEST'],
                    'timeline_checklist'  => VipStatus::all(),
                ]);
            }
            return $setting;
        });
    }
}

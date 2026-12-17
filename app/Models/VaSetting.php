<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VaSetting extends Model
{
    protected $fillable = [
        'selected_project_id',
        'profile_types',
    ];

    protected $casts = [
        'profile_types' => 'array',
    ];

    public static function current(): self
    {
        return DB::transaction(function () {
            $settings = static::lockForUpdate()->first();

            if (!$settings) {
                $settings = static::create([
                    'profile_types' => ['VIRTUAL ATTENDEE'],
                ]);
            }

            return $settings;
        });
    }
}

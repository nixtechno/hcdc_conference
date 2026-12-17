<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            // 'profile-list',
            // 'profile-create',
            // 'profile-edit',
            // 'profile-delete',
            // 'user-create',
            // 'user-edit',
            // 'user-delete',
            // 'user-list',
            // 'attendance-create',
            // 'attendance-list'
            // 'transaction',
            // 'exchange-rate',
            // 'coupon',
            // 'finance-approve',
            // 'sponsorcode-list',
            // 'sponsorcode-create',
            // 'sponsorcode-update',
            // 'generalcode-create',
            // 'sponsor-create',
            // 'sponsor-edit',
            // 'sponsor-delete',
            // 'sponsor-list',
            // 'exhibitor-list',
            // 'booth-list',
            // 'speakers-list',
            // 'media'
            // 'sms',
            // 'badge-activity',
            // 'activity-log',
            // 'onsite-printing',
            // 'booking-hotel',
            // 'invoice-upload',
            // 'attendance-general',
            // 'attendance-plenary',
            // 'attendance-delete',
            //'profile-approve'
             //'workshop-speakers-code-create',
             //'conference-speakers-code-create'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}

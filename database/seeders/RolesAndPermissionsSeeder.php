<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Every permission and role the bcommz code checks (permission:/role: middleware, @can,
 * hasRole), so a fresh install isn't locked out of its own admin pages. Safe to run again:
 * existing permissions and roles are kept, and Admin is given every permission.
 *
 * When you add a new permission check in code, add its name to PERMISSIONS below.
 * Run: php artisan db:seed --class=RolesAndPermissionsSeeder
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public const PERMISSIONS = [
        // Profiles and users
        'profile-list', 'profile-create', 'profile-edit', 'profile-delete', 'profile-approve',
        'user-list', 'user-create', 'user-edit', 'user-delete',
        'role-list', 'role-create', 'role-edit', 'role-delete',
        // Attendance and printing
        'attendance-list', 'attendance-create', 'attendance-edit', 'attendance-delete',
        'attendance-general', 'attendance-plenary', 'onsite-printing', 'badge-activity', 'activity-log',
        // Finance
        'transaction', 'transactions', 'exchange-rate', 'coupon', 'finance-approve', 'invoice-upload',
        // Codes and invitations
        'sponsorcode-list', 'sponsorcode-create', 'sponsorcode-update', 'generalcode-create',
        'workshop-speakers-code-create', 'conference-speakers-code-create', 'invite-manage', 'exhibition-manage', 'speaker-manage',
        // Sponsors, exhibition, speakers, media
        'sponsor-list', 'sponsor-create', 'sponsor-edit', 'sponsor-delete',
        'exhibitor-list', 'booth-list', 'speakers', 'speakers-list', 'media', 'sms',
        'product-list', 'product-create', 'product-edit', 'product-delete',
        // Hotel bookings
        'booking-hotel',
        // VIP workflow (also in App\Constants\VipRole)
        'manage_hotel', 'manage_flight', 'manage_protocol', 'assign_concierge',
        'approve_guest', 'manage_settings', 'update_status',
    ];

    public function run()
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // VIP workflow roles and their permissions first: that seeder sets each VIP role's
        // permissions to a fixed list, so it must run before Admin is given everything.
        $this->call(VipRolesAndPermissionsSeeder::class);

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // Roles named in role: middleware and hasRole checks.
        foreach (['Admin', 'Director', 'Concierge', 'Concierge Lead', 'Hotel Officer', 'Protocol Officer', 'Protocol Lead'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        Role::findByName('Admin', 'web')->syncPermissions(Permission::where('guard_name', 'web')->get());

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command->info('Roles and permissions seeded: '.Permission::count().' permissions, Admin has all of them.');
    }
}

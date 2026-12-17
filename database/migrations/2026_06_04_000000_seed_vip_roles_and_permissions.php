<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SeedVipRolesAndPermissions extends Migration
{
    public function up()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage_hotel',
            'manage_flight',
            'manage_protocol',
            'assign_concierge',
            'approve_guest',
            'manage_settings',
            'update_status',
        ];

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm);
        }

        $rolePermissions = [
            'Admin'           => $permissions,
            'Director'        => $permissions,
            'Hotel Officer'   => ['manage_hotel', 'update_status'],
            'Concierge'       => ['manage_hotel', 'update_status'],
            'Concierge Lead'  => ['manage_hotel', 'assign_concierge', 'update_status'],
            'Protocol Officer' => ['manage_flight', 'manage_protocol', 'update_status'],
            'Protocol Lead'   => ['manage_flight', 'manage_protocol', 'update_status'],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::findOrCreate($roleName);
            $role->syncPermissions($perms);
        }
    }

    public function down()
    {
        // Intentionally left empty — roles and permissions should not be
        // dropped on rollback as they may be assigned to existing users.
    }
}

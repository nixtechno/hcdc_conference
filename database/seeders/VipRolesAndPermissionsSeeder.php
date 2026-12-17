<?php

namespace Database\Seeders;

use App\Constants\VipRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class VipRolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all permissions
        $allPerms = [
            VipRole::PERM_MANAGE_HOTEL,
            VipRole::PERM_MANAGE_FLIGHT,
            VipRole::PERM_MANAGE_PROTOCOL,
            VipRole::PERM_ASSIGN_CONCIERGE,
            VipRole::PERM_APPROVE_GUEST,
            VipRole::PERM_MANAGE_SETTINGS,
            VipRole::PERM_UPDATE_STATUS,
        ];

        foreach ($allPerms as $perm) {
            Permission::findOrCreate($perm);
        }

        // Create roles and assign permissions
        foreach (VipRole::permissionMatrix() as $roleName => $perms) {
            $role = Role::findOrCreate($roleName);
            $role->syncPermissions($perms);
        }

        $this->command->info('VIP roles and permissions seeded.');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class VipWorkflowRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'vip-workflow-access',
            'vip-director-approve',
            'vip-hotel-booking-manage',
            'vip-concierge-manage',
            'vip-protocol-assign',
            'vip-movement-track',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Create Roles and Assign Permissions
        
        // Director
        $director = Role::findOrCreate('Director');
        $director->givePermissionTo(['vip-workflow-access', 'vip-director-approve', 'vip-movement-track']);

        // Hotel Officer
        $hotelOfficer = Role::findOrCreate('Hotel Officer');
        $hotelOfficer->givePermissionTo(['vip-workflow-access', 'vip-hotel-booking-manage', 'vip-movement-track']);

        // Concierge
        $concierge = Role::findOrCreate('Concierge');
        $concierge->givePermissionTo(['vip-workflow-access', 'vip-concierge-manage', 'vip-movement-track']);

        // Protocol Officer
        $protocolOfficer = Role::findOrCreate('Protocol Officer');
        $protocolOfficer->givePermissionTo(['vip-workflow-access', 'vip-movement-track']);

        // Admin
        $admin = Role::findOrCreate('Admin');
        $admin->givePermissionTo(Permission::all());
    }
}

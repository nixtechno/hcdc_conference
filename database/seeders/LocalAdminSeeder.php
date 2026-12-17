<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Admin account for local development only. Sign in with:
 *   email:    admin@hcdc.test
 *   password: password
 * Run: php artisan db:seed --class=LocalAdminSeeder (refuses to run in production).
 */
class LocalAdminSeeder extends Seeder
{
    public function run()
    {
        if (app()->environment('production')) {
            $this->command->error('LocalAdminSeeder is for local development and will not run in production.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => 'admin@hcdc.test'],
            ['name' => 'Local Admin', 'password' => Hash::make('password')]
        );

        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $role->syncPermissions(Permission::where('guard_name', 'web')->get());
        $user->syncRoles([$role]);

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

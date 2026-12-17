<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Roles and permissions every admin page checks; safe to run again.
        $this->call(RolesAndPermissionsSeeder::class);

        // Local admin account (refuses to run in production).
        if (! app()->environment('production')) {
            $this->call(LocalAdminSeeder::class);
        }
    }
}

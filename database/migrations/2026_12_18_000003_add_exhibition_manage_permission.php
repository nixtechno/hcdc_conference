<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Permission for the host admin's Stands and Stand requests pages, granted to the Admin role. */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $now = now();
        $permissionId = DB::table('permissions')->where('name', 'exhibition-manage')->where('guard_name', 'web')->value('id')
            ?? DB::table('permissions')->insertGetId(['name' => 'exhibition-manage', 'guard_name' => 'web', 'created_at' => $now, 'updated_at' => $now]);

        $roleId = Schema::hasTable('roles') ? DB::table('roles')->where('name', 'Admin')->value('id') : null;
        if ($roleId && Schema::hasTable('role_has_permissions')
            && ! DB::table('role_has_permissions')->where(['permission_id' => $permissionId, 'role_id' => $roleId])->exists()) {
            DB::table('role_has_permissions')->insert(['permission_id' => $permissionId, 'role_id' => $roleId]);
        }

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down()
    {
        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('name', 'exhibition-manage')->delete();
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }
    }
};

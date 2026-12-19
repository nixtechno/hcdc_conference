<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Gender on the registration form, and which invitation code a profile was registered with. */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('profiles')) {
            return;
        }
        if (! Schema::hasColumn('profiles', 'gender')) {
            Schema::table('profiles', function (Blueprint $table) {
                $table->string('gender', 20)->nullable();
            });
        }
        if (! Schema::hasColumn('profiles', 'invite_id')) {
            Schema::table('profiles', function (Blueprint $table) {
                $table->unsignedBigInteger('invite_id')->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('profiles')) {
            return;
        }
        foreach (['invite_id', 'gender'] as $column) {
            if (Schema::hasColumn('profiles', $column)) {
                Schema::table('profiles', function (Blueprint $table) use ($column) {
                    if ($column === 'invite_id') {
                        $table->dropIndex(['invite_id']);
                    }
                    $table->dropColumn($column);
                });
            }
        }
    }
};

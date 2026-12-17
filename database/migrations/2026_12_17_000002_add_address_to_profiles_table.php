<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Address fields collected on /registration. */
return new class extends Migration
{
    private array $columns = ['address', 'city', 'state', 'location'];

    public function up()
    {
        if (! Schema::hasTable('profiles')) {
            return;
        }

        Schema::table('profiles', function (Blueprint $table) {
            foreach ($this->columns as $column) {
                if (! Schema::hasColumn('profiles', $column)) {
                    $table->string($column)->nullable();
                }
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('profiles')) {
            return;
        }

        Schema::table('profiles', function (Blueprint $table) {
            foreach (['address', 'city', 'state'] as $column) {
                if (Schema::hasColumn('profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LinkVaDelegatesToProfiles extends Migration
{
    public function up()
    {
        Schema::table('va_delegates', function (Blueprint $table) {
            $table->unsignedBigInteger('profile_id')->nullable()->unique()->after('id');
        });
    }

    public function down()
    {
        Schema::table('va_delegates', function (Blueprint $table) {
            $table->dropUnique(['profile_id']);
            $table->dropColumn('profile_id');
        });
    }
}

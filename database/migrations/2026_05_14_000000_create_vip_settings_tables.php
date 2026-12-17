<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVipSettingsTables extends Migration
{
    public function up()
    {
        Schema::create('vip_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('selected_project_id')->nullable();
            $table->json('guest_profile_types')->nullable();
            $table->json('timeline_checklist')->nullable();
            $table->timestamps();

            $table->index('selected_project_id');
        });

        Schema::create('vip_team_member_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->boolean('is_team_lead')->default(false);
            $table->json('app_capabilities')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vip_team_member_settings');
        Schema::dropIfExists('vip_settings');
    }
}

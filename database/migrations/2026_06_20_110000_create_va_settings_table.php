<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVaSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('va_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('selected_project_id')->nullable();
            $table->json('profile_types')->nullable();
            $table->timestamps();

            $table->index('selected_project_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('va_settings');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('temp_profiles')) {
            return;
        }

        Schema::create('temp_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->string('status')->nullable();
            $table->string('title')->nullable();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('email')->nullable();
            $table->string('organisation')->nullable();
            $table->string('position')->nullable();
            $table->string('contactnumber')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('badge_count')->default(0);
            $table->unsignedTinyInteger('approval')->default(0);
            $table->string('tracking_code')->nullable()->index();
            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();
            $table->text('bio')->nullable();
            $table->text('abstractq')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('sponsor_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('temp_profiles');
    }
};

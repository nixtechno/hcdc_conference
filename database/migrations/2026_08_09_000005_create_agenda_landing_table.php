<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('agenda_landing')) {
            return;
        }

        Schema::create('agenda_landing', function (Blueprint $table) {
            $table->id();
            $table->string('day');
            $table->string('start_time');
            $table->string('end_time');
            $table->string('image')->nullable();
            $table->string('speaker_name')->nullable();
            $table->string('session_name');
            $table->text('session_description')->nullable();
            $table->integer('placement')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agenda_landing');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Applications to speak, from the public speaker form (/speaker-registration). The headshot is
 * stored privately (storage/app/speaker-photos) and shown in the host admin's Speakers page.
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('speaker_applications')) {
            return;
        }

        Schema::create('speaker_applications', function (Blueprint $table) {
            $table->id();
            $table->string('title', 20);
            $table->string('firstname', 100);
            $table->string('lastname', 100);
            $table->string('email', 190);
            $table->string('contactnumber', 40);
            $table->string('organisation', 190);
            $table->string('position', 190);
            $table->string('location', 120);
            $table->string('track', 40);
            $table->string('format', 60);
            $table->string('talk_title', 190);
            $table->text('abstract');
            $table->text('bio');
            $table->string('photo_path')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter', 60)->nullable();
            $table->string('facebook')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index('track');
        });
    }

    public function down()
    {
        Schema::dropIfExists('speaker_applications');
    }
};

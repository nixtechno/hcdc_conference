<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Personal invitations generated in bcommz (Invitations menu). Each invite carries one person's
 * details and a unique registration code. The guest enters the code on /registration, confirms
 * the prefilled details, and a profile is created with the code as its tracking code (the value
 * in the confirmation QR code that badge printing looks up). The older bulk access codes in the
 * `codes` table keep working alongside this.
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('invites')) {
            return;
        }

        Schema::create('invites', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('type', 40);
            $table->string('title', 20)->nullable();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email');
            $table->string('contactnumber', 40)->nullable();
            $table->string('position')->nullable();
            $table->string('organisation')->nullable();
            $table->string('address')->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('location', 120)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('emailed_at')->nullable();
            $table->unsignedInteger('email_count')->default(0);
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('registered_at')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('create_user_id')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index('registered_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('invites');
    }
};

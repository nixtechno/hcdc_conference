<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stand requests sent from the form on the public exhibition page (/exhibit). The host admin
 * reviews them under Stand requests: allocate a stand (which emails a claim code) or decline.
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('stand_requests')) {
            return;
        }

        Schema::create('stand_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 40);
            $table->string('sector')->nullable();
            $table->string('preferred_stand', 20)->nullable();
            $table->text('requirements')->nullable();
            $table->string('status', 20)->default('new');
            $table->string('stand', 5)->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->unsignedBigInteger('decided_by')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stand_requests');
    }
};

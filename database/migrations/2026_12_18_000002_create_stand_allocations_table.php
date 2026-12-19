<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per allocated exhibition stand (A01–A04, B01–B40). A stand with no row is available.
 * Allocating emails the exhibitor a claim code (status "sent"); entering it on the exhibitor portal
 * claims the stand (status "claimed") and the code becomes their access code. Cancelling or
 * releasing a stand deletes its row.
 */
return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('stand_allocations')) {
            return;
        }

        Schema::create('stand_allocations', function (Blueprint $table) {
            $table->id();
            $table->string('stand', 5)->unique();
            $table->unsignedBigInteger('stand_request_id')->nullable();
            $table->string('company');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->string('rate', 60)->nullable();
            $table->string('claim_code', 20)->unique();
            $table->string('status', 20)->default('sent');
            $table->timestamp('code_sent_at')->nullable();
            $table->unsignedInteger('code_email_count')->default(0);
            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedBigInteger('allocated_by')->nullable();
            $table->timestamps();

            $table->index('stand_request_id');
            $table->index('email');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stand_allocations');
    }
};

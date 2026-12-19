<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Badges an exhibitor scanned at their stand (exhibitor app). One row per visitor per stand:
 * scanning the same badge again keeps the first scan. client_id is the id the phone gave a scan
 * it queued offline, so a retried sync can't save it twice.
 */
class CreateExhibitorScansTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('exhibitor_scans')) {
            return;
        }

        Schema::create('exhibitor_scans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stand_allocation_id');
            $table->unsignedBigInteger('profile_id');
            $table->string('badge_code', 20);
            $table->string('client_id', 64)->nullable();
            $table->timestamp('scanned_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['stand_allocation_id', 'profile_id']);
            $table->index(['stand_allocation_id', 'scanned_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exhibitor_scans');
    }
}

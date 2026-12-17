<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVipWorkflowTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vip_workflows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id');
            $table->string('status')->default('Registered');
            $table->string('priority_level')->nullable(); // VIP, VVIP, Delegate
            $table->unsignedBigInteger('assigned_concierge_id')->nullable();
            $table->timestamps();

            // MyISAM doesn't support foreign keys, but we'll keep the columns
            $table->index('profile_id');
            $table->index('assigned_concierge_id');
        });

        Schema::create('vip_hotel_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vip_workflow_id');
            $table->string('hotel_name')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('room_details')->nullable();
            $table->timestamps();

            $table->index('vip_workflow_id');
        });

        Schema::create('vip_flight_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vip_workflow_id');
            $table->string('airline')->nullable();
            $table->string('flight_number')->nullable();
            $table->dateTime('arrival_time')->nullable();
            $table->dateTime('departure_time')->nullable();
            $table->string('visa_status')->nullable();
            $table->text('immigration_notes')->nullable();
            $table->text('transport_notes')->nullable();
            $table->timestamps();

            $table->index('vip_workflow_id');
        });

        Schema::create('vip_protocol_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vip_workflow_id');
            $table->unsignedBigInteger('user_id'); // Protocol Officer
            $table->string('vehicle_type')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('driver_name')->nullable();
            $table->timestamps();

            $table->index('vip_workflow_id');
            $table->index('user_id');
        });

        Schema::create('vip_workflow_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vip_workflow_id');
            $table->unsignedBigInteger('user_id')->nullable(); // Actor
            $table->string('action');
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index('vip_workflow_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vip_workflow_logs');
        Schema::dropIfExists('vip_protocol_assignments');
        Schema::dropIfExists('vip_flight_details');
        Schema::dropIfExists('vip_hotel_bookings');
        Schema::dropIfExists('vip_workflows');
    }
}

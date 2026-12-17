<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMealPlanToVipHotelBookings extends Migration
{
    public function up()
    {
        Schema::table('vip_hotel_bookings', function (Blueprint $table) {
            $table->string('meal_plan', 50)->nullable()->after('room_details');
        });
    }

    public function down()
    {
        Schema::table('vip_hotel_bookings', function (Blueprint $table) {
            $table->dropColumn('meal_plan');
        });
    }
}

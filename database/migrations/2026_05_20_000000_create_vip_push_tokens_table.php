<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVipPushTokensTable extends Migration
{
    public function up()
    {
        Schema::create('vip_push_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('fcm_token', 512);
            $table->string('device_type', 20)->nullable(); // android / ios
            $table->timestamps();

            $table->unique(['user_id', 'fcm_token'], 'vip_push_tokens_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vip_push_tokens');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('codes')) {
            return;
        }

        Schema::create('codes', function (Blueprint $table) {
            $table->id();
            $table->string('generated_code')->unique();
            $table->integer('qty')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger('vip')->default(0);
            $table->unsignedInteger('exhibitor')->default(0);
            $table->unsignedInteger('speaker')->default(0);
            $table->unsignedInteger('delegate')->default(0);
            $table->unsignedInteger('media')->default(0);
            $table->unsignedInteger('visitor')->default(0);
            $table->unsignedInteger('guest')->default(0);
            $table->unsignedInteger('diplomat')->default(0);
            $table->unsignedBigInteger('create_user_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('codes');
    }
};

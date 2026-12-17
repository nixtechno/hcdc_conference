<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tables the admin dashboard reads that came from the old bcommz database and had no migration
 * (projects, attendances, sponsors). Each is created only when missing, so an existing database
 * is left alone. Columns follow the models and the queries that use them.
 */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('short_name')->nullable();
                $table->date('event_start')->nullable();
                $table->date('event_end')->nullable();
                $table->string('venue')->nullable();
                $table->string('location')->nullable();
                $table->string('passport')->nullable();
                $table->text('description')->nullable();
                $table->string('eventcode')->nullable();
                $table->unsignedBigInteger('create_user_id')->nullable();
                $table->unsignedBigInteger('update_user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            // A fresh database gets the current event, so the project picker after sign-in has an entry.
            DB::table('projects')->insert([
                'name' => 'Host Communities Development Conference 2027',
                'short_name' => 'HCDC 2027',
                'event_start' => '2027-04-06',
                'event_end' => '2027-04-08',
                'venue' => 'Abuja Continental Hotel',
                'location' => 'Abuja, Nigeria',
                'passport' => '../assets/hcdc-2027.svg', // the picker shows asset('uploads/'.passport)
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (! Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('badge_to_profile_id')->nullable();
                $table->unsignedBigInteger('project_id')->nullable();
                $table->string('type')->nullable();
                $table->unsignedBigInteger('create_user_id')->nullable();
                $table->unsignedBigInteger('update_user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('sponsors')) {
            Schema::create('sponsors', function (Blueprint $table) {
                $table->id();
                $table->string('company_name');
                $table->string('short_name')->nullable();
                $table->text('company_description')->nullable();
                $table->string('category')->nullable();
                $table->string('address')->nullable();
                $table->string('cphone_number')->nullable();
                $table->string('cperson')->nullable();
                $table->string('sphone_number')->nullable();
                $table->string('sperson')->nullable();
                $table->unsignedTinyInteger('trash')->default(1);
                $table->unsignedBigInteger('project_id')->nullable();
                $table->unsignedBigInteger('create_user_id')->nullable();
                $table->unsignedBigInteger('update_user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        // Not reversible: on an existing database these tables hold the old system's data.
    }
};

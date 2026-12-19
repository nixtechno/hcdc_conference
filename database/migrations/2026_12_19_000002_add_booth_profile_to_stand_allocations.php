<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The booth profile an exhibitor edits in the exhibitor app: about text, website, logo, photos, booth contact. */
class AddBoothProfileToStandAllocations extends Migration
{
    private const COLUMNS = [
        'website' => ['string', 190],
        'about' => ['text', null],
        'logo_path' => ['string', 190],
        'photos' => ['text', null],
        'booth_contact_name' => ['string', 190],
        'booth_contact_role' => ['string', 190],
        'booth_contact_email' => ['string', 190],
        'booth_contact_phone' => ['string', 40],
    ];

    public function up()
    {
        if (! Schema::hasTable('stand_allocations')) {
            return;
        }

        foreach (self::COLUMNS as $name => [$type, $length]) {
            if (Schema::hasColumn('stand_allocations', $name)) {
                continue;
            }
            Schema::table('stand_allocations', function (Blueprint $table) use ($name, $type, $length) {
                ($length ? $table->{$type}($name, $length) : $table->{$type}($name))->nullable();
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('stand_allocations')) {
            return;
        }

        foreach (array_keys(self::COLUMNS) as $name) {
            if (Schema::hasColumn('stand_allocations', $name)) {
                Schema::table('stand_allocations', function (Blueprint $table) use ($name) {
                    $table->dropColumn($name);
                });
            }
        }
    }
}

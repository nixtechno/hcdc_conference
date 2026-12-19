<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Group invitations: the other people one code registers (the invitee is the invite's own fields),
 * and the address the code was last emailed to.
 */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('invites')) {
            return;
        }
        if (! Schema::hasColumn('invites', 'guests')) {
            Schema::table('invites', function (Blueprint $table) {
                $table->text('guests')->nullable();
            });
        }
        if (! Schema::hasColumn('invites', 'sent_to')) {
            Schema::table('invites', function (Blueprint $table) {
                $table->string('sent_to', 190)->nullable();
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('invites')) {
            return;
        }
        foreach (['sent_to', 'guests'] as $column) {
            if (Schema::hasColumn('invites', $column)) {
                Schema::table('invites', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};

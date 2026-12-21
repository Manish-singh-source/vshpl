<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Women / Kids forms can now be used to buy only a jersey and/or food coupons
     * without playing. `is_player` marks real players; role and jersey details
     * become optional for non-players.
     */
    public function up(): void
    {
        foreach (['women_registrations', 'kids_registrations'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->boolean('is_player')->default(true)->after('full_name');
                $table->string('player_roles')->nullable()->change();
                $table->string('tshirt_size', 5)->nullable()->change();
                $table->string('jersey_number', 3)->nullable()->change();
                $table->string('jersey_name', 15)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        foreach (['women_registrations', 'kids_registrations'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('is_player');
            });
        }
    }
};

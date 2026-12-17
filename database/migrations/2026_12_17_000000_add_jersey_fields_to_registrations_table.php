<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            // Stored as text so numbers like "07" keep their leading zero
            $table->string('jersey_number', 3)->nullable()->after('tshirt_size');
            $table->string('jersey_name', 15)->nullable()->after('jersey_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['jersey_number', 'jersey_name']);
        });
    }
};

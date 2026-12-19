<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Stores the "I want to be a Sponsor" choice from the VSHPL registration form. */
    public function up(): void
    {
        if (!Schema::hasColumn('registrations', 'is_sponsor')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->boolean('is_sponsor')->default(false)->after('is_owner');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('registrations', 'is_sponsor')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->dropColumn('is_sponsor');
            });
        }
    }
};

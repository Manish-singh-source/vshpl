<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The sponsor PDF upload was removed from the VSHPL registration form,
     * so the column is no longer written or read anywhere.
     */
    public function up(): void
    {
        if (Schema::hasColumn('registrations', 'sponsor_pdf')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->dropColumn('sponsor_pdf');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('registrations', 'sponsor_pdf')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->string('sponsor_pdf')->nullable()->after('is_owner');
            });
        }
    }
};

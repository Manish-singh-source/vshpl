<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kids form now asks whether the child is a boy or a girl.
     * Nullable so registrations made before this change stay valid.
     */
    public function up(): void
    {
        Schema::table('kids_registrations', function (Blueprint $table) {
            $table->string('gender', 10)->nullable()->after('age');
        });
    }

    public function down(): void
    {
        Schema::table('kids_registrations', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};

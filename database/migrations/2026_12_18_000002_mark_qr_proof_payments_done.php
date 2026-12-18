<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('registrations')
            ->where('payment_method', 'qr')
            ->whereNotNull('payment_screenshot')
            ->update(['payment' => 'Done']);
    }

    public function down(): void
    {
        DB::table('registrations')
            ->where('payment_method', 'qr')
            ->whereNotNull('payment_screenshot')
            ->update(['payment' => 'Pending']);
    }
};

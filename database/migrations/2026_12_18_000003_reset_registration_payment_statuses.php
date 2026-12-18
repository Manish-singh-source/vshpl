<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('registrations')->update(['payment' => 'Pending']);
    }

    public function down(): void
    {
        // Payment verification is an administrative state and is not safely reversible.
    }
};

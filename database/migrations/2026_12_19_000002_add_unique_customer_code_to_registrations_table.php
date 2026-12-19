<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reservation codes (VSH0001...) must never repeat.
     * If duplicates already exist, the extra copies are renumbered after the highest code first,
     * so the unique index can always be added.
     */
    public function up(): void
    {
        $codes = DB::table('registrations')->orderBy('id')->get(['id', 'customer_code']);
        $highest = $codes->map(fn ($r) => (int) preg_replace('/\D/', '', (string) $r->customer_code))->max() ?? 0;
        $seen = [];

        foreach ($codes as $row) {
            $code = (string) $row->customer_code;
            if ($code !== '' && !isset($seen[$code])) {
                $seen[$code] = true;
                continue;
            }
            // duplicate or empty code -> give it the next free number
            $new = 'VSH' . str_pad((string) ++$highest, 4, '0', STR_PAD_LEFT);
            DB::table('registrations')->where('id', $row->id)->update(['customer_code' => $new]);
            $seen[$new] = true;
            echo "  Renumbered duplicate reservation code {$code} (id {$row->id}) -> {$new}\n";
        }

        Schema::table('registrations', function (Blueprint $table) {
            $table->unique('customer_code');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropUnique(['customer_code']);
        });
    }
};

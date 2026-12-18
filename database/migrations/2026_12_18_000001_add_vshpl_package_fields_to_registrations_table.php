<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->json('women_details')->nullable()->after('payment_screenshot');
            $table->json('kids_details')->nullable()->after('women_details');
            $table->json('additional_jerseys')->nullable()->after('kids_details');
            $table->unsignedTinyInteger('food_coupon_quantity')->default(1)->after('additional_jerseys');
            $table->unsignedSmallInteger('additional_jersey_quantity')->default(0)->after('food_coupon_quantity');
            $table->unsignedInteger('registration_fee')->default(1000)->after('additional_jersey_quantity');
            $table->unsignedInteger('total_amount')->default(1000)->after('registration_fee');
            $table->enum('payment_method', ['qr', 'cash'])->default('qr')->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'women_details', 'kids_details', 'additional_jerseys',
                'food_coupon_quantity', 'additional_jersey_quantity',
                'registration_fee', 'total_amount', 'payment_method',
            ]);
        });
    }
};

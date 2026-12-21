<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Standalone VSHPL Women (/vshw) and Kids (/vshk) registrations, kept apart from the
     * men's `registrations` table.
     */
    public function up(): void
    {
        Schema::create('women_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code')->unique();
            $table->string('profile_image')->nullable();
            $table->string('full_name');
            $this->contactAndKitColumns($table);
            $table->boolean('is_owner')->default(false);
            $table->boolean('is_sponsor')->default(false);
            $this->paymentColumns($table);
            $table->timestamps();
        });

        Schema::create('kids_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code')->unique();
            $table->string('profile_image')->nullable();
            $table->string('full_name');
            $table->unsignedTinyInteger('age');
            $table->string('guardian_name');
            $this->contactAndKitColumns($table);
            $this->paymentColumns($table);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kids_registrations');
        Schema::dropIfExists('women_registrations');
    }

    private function contactAndKitColumns(Blueprint $table): void
    {
        $table->string('house_number');
        $table->string('wing', 5);
        $table->string('contact_number', 15);
        $table->string('email');
        $table->string('player_roles');
        $table->string('tshirt_size', 5);
        $table->string('jersey_number', 3);
        $table->string('jersey_name', 15);
    }

    private function paymentColumns(Blueprint $table): void
    {
        $table->boolean('agreement')->default(false);
        $table->json('additional_jerseys')->nullable();
        $table->unsignedSmallInteger('additional_jersey_quantity')->default(0);
        $table->unsignedTinyInteger('food_coupon_quantity')->default(1);
        $table->unsignedInteger('registration_fee');
        $table->unsignedInteger('total_amount');
        $table->string('payment_method', 10);
        $table->string('payment_screenshot')->nullable();
        $table->string('payment', 20)->default('Pending');
    }
};

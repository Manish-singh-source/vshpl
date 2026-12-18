<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'profile_image',
        'customer_code',
        'full_name',
        'house_number',
        'wing',
        'contact_number',
        'email',
        'team_category',
        'player_roles',
        'tshirt_size',
        'jersey_number',
        'jersey_name',
        'is_owner',
        'agreement',
        'payment',
        'sponsor_pdf',
        'payment_screenshot',
        'women_details',
        'kids_details',
        'additional_jerseys',
        'food_coupon_quantity',
        'additional_jersey_quantity',
        'registration_fee',
        'total_amount',
        'payment_method',
    ];

    protected $casts = [
        'women_details' => 'array',
        'kids_details' => 'array',
        'additional_jerseys' => 'array',
        'is_owner' => 'boolean',
        'agreement' => 'boolean',
    ];
}

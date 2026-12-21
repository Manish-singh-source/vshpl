<?php

namespace App\Models;

use App\Models\Concerns\IsCategoryRegistration;
use Illuminate\Database\Eloquent\Model;

class WomenRegistration extends Model
{
    use IsCategoryRegistration;

    public const CATEGORY = 'Women';
    public const CODE_PREFIX = 'VSW';

    protected $fillable = [
        'customer_code',
        'profile_image',
        'full_name',
        'is_player',
        'house_number',
        'wing',
        'contact_number',
        'email',
        'player_roles',
        'tshirt_size',
        'jersey_number',
        'jersey_name',
        'is_owner',
        'is_sponsor',
        'agreement',
        'additional_jerseys',
        'additional_jersey_quantity',
        'food_coupon_quantity',
        'registration_fee',
        'total_amount',
        'payment_method',
        'payment_screenshot',
        'payment',
    ];

    protected $casts = [
        'is_owner' => 'boolean',
        'is_sponsor' => 'boolean',
    ];
}

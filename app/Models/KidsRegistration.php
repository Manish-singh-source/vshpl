<?php

namespace App\Models;

use App\Models\Concerns\IsCategoryRegistration;
use Illuminate\Database\Eloquent\Model;

class KidsRegistration extends Model
{
    use IsCategoryRegistration;

    public const CATEGORY = 'Kids';
    public const CODE_PREFIX = 'VSK';

    protected $fillable = [
        'customer_code',
        'profile_image',
        'full_name',
        'is_player',
        'age',
        'gender',
        'guardian_name',
        'house_number',
        'wing',
        'contact_number',
        'email',
        'player_roles',
        'tshirt_size',
        'jersey_number',
        'jersey_name',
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
}

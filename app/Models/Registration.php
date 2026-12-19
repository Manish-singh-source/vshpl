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
        'is_sponsor',
        'agreement',
        'payment',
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
        'is_sponsor' => 'boolean',
        'agreement' => 'boolean',
    ];

    /**
     * Food coupons to hand out:
     * 1 included with the player + additional bought + 1 for every woman / kid (included in their Rs 500).
     *
     * @return array{included:int, additional:int, guests:int, total:int, label:string}
     */
    public function foodCoupons(): array
    {
        $additional = max(0, (int) ($this->food_coupon_quantity ?? 1) - 1);
        $guests = count($this->women_details ?? []) + count($this->kids_details ?? []);
        $total = 1 + $additional + $guests;

        $label = "1 + {$additional}" . ($guests ? " + {$guests} (guests)" : '') . " = {$total} total";

        return compact('additional', 'guests', 'total', 'label') + ['included' => 1];
    }
}

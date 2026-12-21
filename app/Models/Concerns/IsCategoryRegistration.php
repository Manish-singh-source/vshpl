<?php

namespace App\Models\Concerns;

/**
 * Shared behaviour of the standalone Women / Kids registrations.
 * Each model defines CATEGORY ('Women' / 'Kids') and CODE_PREFIX ('VSW' / 'VSK').
 */
trait IsCategoryRegistration
{
    public function initializeIsCategoryRegistration(): void
    {
        $this->mergeCasts([
            'additional_jerseys' => 'array',
            'agreement' => 'boolean',
        ]);
    }

    /** Lets the shared cricket email template print the category, like the men's registrations. */
    public function getTeamCategoryAttribute(): string
    {
        return static::CATEGORY;
    }

    /**
     * Food coupons to hand out: 1 included + additional bought.
     *
     * @return array{included:int, additional:int, guests:int, total:int, label:string}
     */
    public function foodCoupons(): array
    {
        $additional = max(0, (int) ($this->food_coupon_quantity ?? 1) - 1);
        $total = 1 + $additional;

        return [
            'included' => 1,
            'additional' => $additional,
            'guests' => 0,
            'total' => $total,
            'label' => "1 + {$additional} = {$total} total",
        ];
    }
}

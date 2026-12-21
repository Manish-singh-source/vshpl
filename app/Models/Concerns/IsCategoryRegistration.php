<?php

namespace App\Models\Concerns;

/**
 * Shared behaviour of the standalone Women / Kids registrations.
 * Each model defines CATEGORY ('Women' / 'Kids') and CODE_PREFIX ('VSW' / 'VSK').
 *
 * An entry is either a player (Rs 600, includes 1 jersey + 1 food coupon) or a
 * non-player who only buys a jersey and/or food coupons (Rs 250 each).
 */
trait IsCategoryRegistration
{
    /** Player registration fee: includes 1 jersey + 1 food coupon. */
    public const PLAYER_FEE = 600;

    /** Each jersey / food coupon bought on top (or bought alone by a non-player). */
    public const ITEM_PRICE = 250;

    public function initializeIsCategoryRegistration(): void
    {
        $this->mergeCasts([
            'additional_jerseys' => 'array',
            'agreement' => 'boolean',
            'is_player' => 'boolean',
        ]);
    }

    /**
     * Amount payable.
     *  - Player:     600 + (food - 1) x 250 + extra jerseys x 250
     *  - Non-player: (main jersey + extra jerseys) x 250 + food x 250
     */
    public static function priceFor(bool $isPlayer, bool $hasJersey, int $food, int $extraJerseys): int
    {
        if ($isPlayer) {
            return self::PLAYER_FEE + max(0, $food - 1) * self::ITEM_PRICE + $extraJerseys * self::ITEM_PRICE;
        }

        return ($hasJersey ? 1 + $extraJerseys : 0) * self::ITEM_PRICE + $food * self::ITEM_PRICE;
    }

    /** Lets the shared cricket email template print the category, like the men's registrations. */
    public function getTeamCategoryAttribute(): string
    {
        return static::CATEGORY;
    }

    /** Players always get a jersey; a non-player has one only if they ordered it. */
    public function hasJersey(): bool
    {
        return $this->is_player || filled($this->jersey_name);
    }

    public function jerseyCount(): int
    {
        return ($this->hasJersey() ? 1 : 0) + (int) $this->additional_jersey_quantity;
    }

    /** "Player", "Jersey + Food", "Jersey only" or "Food only". */
    public function typeLabel(): string
    {
        if ($this->is_player) {
            return 'Player';
        }
        $food = (int) $this->food_coupon_quantity > 0;

        return match (true) {
            $this->hasJersey() && $food => 'Jersey + Food',
            $this->hasJersey() => 'Jersey only',
            default => 'Food only',
        };
    }

    /**
     * Food coupons to hand out. Players get 1 included + any bought; non-players only what they bought.
     *
     * @return array{included:int, additional:int, guests:int, total:int, label:string}
     */
    public function foodCoupons(): array
    {
        $total = max(0, (int) $this->food_coupon_quantity);
        $included = $this->is_player ? 1 : 0;
        $total = max($total, $included);
        $additional = $total - $included;

        return [
            'included' => $included,
            'additional' => $additional,
            'guests' => 0,
            'total' => $total,
            'label' => $this->is_player
                ? "1 + {$additional} = {$total} total"
                : ($total ? "{$total} bought" : 'None'),
        ];
    }
}

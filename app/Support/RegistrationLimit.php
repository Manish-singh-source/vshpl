<?php

namespace App\Support;

use App\Models\KidsRegistration;
use App\Models\Registration;
use App\Models\WomenRegistration;

/**
 * Separate VSHPL player limit for each form: Men 60, Women 27, Kids 27.
 */
class RegistrationLimit
{
    public const LIMITS = [
        'men' => 60,
        'women' => 27,
        'kids' => 27,
    ];

    private const MODELS = [
        'men' => Registration::class,
        'women' => WomenRegistration::class,
        'kids' => KidsRegistration::class,
    ];

    public static function max(string $category): int
    {
        return self::LIMITS[$category];
    }

    public static function message(string $category): string
    {
        return 'The ' . self::max($category) . ' registration entries have been completed. We are currently unable to accept any more entries.';
    }

    /**
     * Player places taken in one category. Women / Kids entries that only buy a
     * jersey or food coupons (is_player = 0) do not use a place.
     * Pass $lock = true inside a DB transaction so two simultaneous sign-ups
     * cannot both take the last place.
     */
    public static function count(string $category, bool $lock = false): int
    {
        $model = self::MODELS[$category];
        $query = $lock ? $model::lockForUpdate() : $model::query();
        if ($category !== 'men') {
            $query->where('is_player', true);
        }

        return $query->count();
    }

    public static function isFull(string $category, bool $lock = false): bool
    {
        return self::count($category, $lock) >= self::max($category);
    }
}

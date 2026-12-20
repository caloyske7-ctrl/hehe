<?php
namespace Lakbay\Services;

use Lakbay\Core\Config;

final class SeatLayout
{
    public static function rows(): int         { return Config::get('seats')['rows']; }
    public static function cols(): array       { return Config::get('seats')['cols']; }
    public static function max(): int          { return Config::get('seats')['max_per_booking']; }
    public static function businessRows(): int { return (int)(Config::get('seats')['business_rows'] ?? 0); }
    public static function total(): int        { return self::rows() * count(self::cols()); }

    public static function isValid(string $code): bool
    {
        return (bool)preg_match('/^([1-9]\d?)([A-Z])$/', $code, $m)
            && (int)$m[1] <= self::rows() && in_array($m[2], self::cols(), true);
    }

    public static function rowOf(string $code): int
    {
        return (int)preg_replace('/[^0-9]/', '', $code);
    }

    public static function isBusiness(string $code): bool
    {
        $r = self::rowOf($code);
        return $r >= 1 && $r <= self::businessRows();
    }

    public static function classOf(string $code): string
    {
        return self::isBusiness($code) ? 'Business' : 'Economy';
    }

    /** @param string[] $seats */
    public static function totalFor(array $seats, float $economyPrice, float $businessPrice): float
    {
        $sum = 0.0;
        foreach ($seats as $s) $sum += self::isBusiness($s) ? $businessPrice : $economyPrice;
        return $sum;
    }
}

<?php

namespace App\Domain;

/**
 * Materi 10: Static & Final Class
 * Final class utilitas yang tidak boleh diwarisi, menyediakan method static perhitungan pajak & biaya layanan.
 */
final class TicketPricingHelper
{
    public const SERVICE_FEE_PER_SEAT = 3500;
    public const ENTERTAINMENT_TAX_RATE = 0.10; // Pajak Hiburan 10%

    public static function calculateServiceFee(int $seatCount): float
    {
        return $seatCount * self::SERVICE_FEE_PER_SEAT;
    }

    public static function calculateTax(float $netAmount): float
    {
        return round($netAmount * self::ENTERTAINMENT_TAX_RATE, 2);
    }

    public static function isWeekendShow(string $showDate): bool
    {
        $dayOfWeek = (int) date('N', strtotime($showDate));
        return $dayOfWeek >= 5; // Jumat, Sabtu, Minggu
    }
}

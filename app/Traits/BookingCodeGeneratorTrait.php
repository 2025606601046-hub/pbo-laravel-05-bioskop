<?php
namespace App\Traits;

trait BookingCodeGeneratorTrait
{
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public static function generateTicketCode(string $prefix = 'LN'): string
    {
        return strtoupper($prefix . '-' . date('Ymd') . '-' . substr(uniqid(), -5));
    }
}

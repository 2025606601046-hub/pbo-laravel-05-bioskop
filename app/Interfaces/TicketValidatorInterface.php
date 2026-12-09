<?php

namespace App\Interfaces;

/**
 * Materi 9: Interface
 * Kontrak perilaku untuk validasi tiket digital & perhitungan tarif promo.
 */
interface TicketValidatorInterface
{
    public function validateBookingQuota(int $requestedSeats, int $availableSeats): bool;

    public function generateTicketCode(int $scheduleId, string $seatNumber): string;

    public function isEligibleForPromo(string $promoCode, float $subtotal): bool;
}

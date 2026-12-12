<?php
namespace App\Domain;

final class RegularSeat extends TheaterSeat
{
    public function calculatePrice(): float
    {
        return $this->isWeekend ? $this->basePrice + 10000 : $this->basePrice;
    }

    public function getCategoryLabel(): string
    {
        return 'Reguler (' . $this->getSeatCode() . ')';
    }

    public function getFacilities(): array
    {
        return [
            'Kursi Standar Ergonomis',
            'Akses Audio Surround Studio',
            'E-Ticket Digital QR Code',
        ];
    }
}

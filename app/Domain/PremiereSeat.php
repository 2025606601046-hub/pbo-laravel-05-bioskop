<?php
namespace App\Domain;

final class PremiereSeat extends TheaterSeat
{
    public function calculatePrice(): float
    {
        $price = ($this->basePrice * 1.5) + 15000;
        return $this->isWeekend ? $price + 10000 : $price;
    }

    public function getCategoryLabel(): string
    {
        return 'Premiere VIP (' . $this->getSeatCode() . ')';
    }

    public function getFacilities(): array
    {
        return [
            'Kursi Recliner Kulit Premium (Baris VIP)',
            'Welcome Drink & Popcorn Independen',
            'Prioritas Jalur Masuk Studio',
            'E-Ticket Digital QR Code',
        ];
    }
}

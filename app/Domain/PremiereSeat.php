<?php
namespace App\Domain;

final class PremiereSeat extends AbstractSeatType
{
    private float $surcharge = 25000;

    public function calculatePrice(): float
    {
        return $this->basePrice + $this->surcharge;
    }

    public function getCategoryLabel(): string
    {
        return 'Premiere VIP (' . $this->getSeatCode() . ')';
    }
}

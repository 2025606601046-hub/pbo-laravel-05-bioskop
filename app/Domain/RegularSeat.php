<?php
namespace App\Domain;

final class RegularSeat extends AbstractSeatType
{
    public function calculatePrice(): float
    {
        return $this->basePrice;
    }

    public function getCategoryLabel(): string
    {
        return 'Reguler (' . $this->getSeatCode() . ')';
    }
}

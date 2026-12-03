<?php
namespace App\Domain;

use App\Interfaces\SeatPricingInterface;

abstract class AbstractSeatType implements SeatPricingInterface
{
    private string $seatCode;
    protected float $basePrice;

    public function __construct(string $seatCode, float $basePrice)
    {
        $this->seatCode = $seatCode;
        $this->basePrice = $basePrice;
    }

    public function getSeatCode(): string
    {
        return $this->seatCode;
    }

    public function setBasePrice(float $price): void
    {
        $this->basePrice = $price;
    }

    abstract public function calculatePrice(): float;
}

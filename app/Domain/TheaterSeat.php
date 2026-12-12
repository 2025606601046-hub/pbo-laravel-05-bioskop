<?php
namespace App\Domain;

use App\Interfaces\SeatPricingInterface;

abstract class TheaterSeat implements SeatPricingInterface
{
    private string $seatCode;
    protected float $basePrice;
    protected bool $isWeekend;

    public function __construct(string $seatCode, float $basePrice, bool $isWeekend = false)
    {
        $this->seatCode = strtoupper(trim($seatCode));
        $this->basePrice = $basePrice;
        $this->isWeekend = $isWeekend;
    }

    public function getSeatCode(): string
    {
        return $this->seatCode;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function setBasePrice(float $price): void
    {
        $this->basePrice = $price;
    }

    public function isWeekend(): bool
    {
        return $this->isWeekend;
    }

    abstract public function calculatePrice(): float;

    public function calculateFinalSeatPrice(): float
    {
        return $this->calculatePrice();
    }

    abstract public function getCategoryLabel(): string;

    public function getSeatCategoryLabel(): string
    {
        return $this->getCategoryLabel();
    }

    abstract public function getFacilities(): array;
}

<?php
namespace App\Interfaces;

interface SeatPricingInterface
{
    public function calculatePrice(): float;
    public function getCategoryLabel(): string;
}

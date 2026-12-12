<?php
namespace App\Interfaces;

interface SeatPricingInterface
{
    public function calculatePrice(): float;
    public function calculateFinalSeatPrice(): float;
    public function getCategoryLabel(): string;
    public function getSeatCategoryLabel(): string;
    public function getFacilities(): array;
}

<?php

namespace App\Domain;

/**
 * Materi 1-5 & 8: Abstract Parent Class
 * Merepresentasikan entitas dasar kursi teater yang tidak dapat diinstansiasi langsung.
 * Menerapkan Encapsulation (private & protected), __construct(), __destruct(), getter/setter.
 */
abstract class TheaterSeat
{
    private string $seatCode;
    protected float $basePrice;
    protected bool $isWeekend;
    protected array $facilities = [];

    public function __construct(string $seatCode, float $basePrice, bool $isWeekend = false)
    {
        $this->setSeatCode($seatCode);
        $this->basePrice = max(0, $basePrice);
        $this->isWeekend = $isWeekend;
    }

    public function __destruct()
    {
        // Siklus hidup objek selesai saat proses perhitungan tiket berakhir
    }

    // Encapsulation: Getter & Setter
    public function getSeatCode(): string
    {
        return $this->seatCode;
    }

    public function setSeatCode(string $seatCode): void
    {
        $this->seatCode = strtoupper(trim($seatCode));
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function getFacilities(): array
    {
        return $this->facilities;
    }

    // Materi 8: Abstract method yang wajib di-override oleh child class (Polymorphism)
    abstract public function calculateFinalSeatPrice(): float;

    abstract public function getSeatCategoryLabel(): string;

    public function getSeatSummary(): array
    {
        return [
            'seat_code' => $this->getSeatCode(),
            'category'  => $this->getSeatCategoryLabel(),
            'price'     => $this->calculateFinalSeatPrice(),
            'facilities'=> $this->getFacilities(),
        ];
    }
}

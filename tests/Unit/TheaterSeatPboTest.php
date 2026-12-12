<?php

namespace Tests\Unit;

use App\Domain\PremiereSeat;
use App\Domain\RegularSeat;
use App\Domain\TicketPricingHelper;
use PHPUnit\Framework\TestCase;

class TheaterSeatPboTest extends TestCase
{
    public function test_polymorphism_regular_vs_premiere_seat_pricing(): void
    {
        $regularWeekday = new RegularSeat('c4', 40000, false);
        $premiereWeekday = new PremiereSeat('a1', 40000, false);

        // Encapsulation: seat code otomatis uppercase
        $this->assertEquals('C4', $regularWeekday->getSeatCode());
        $this->assertEquals('A1', $premiereWeekday->getSeatCode());

        // Polymorphism: perhitungan berbeda pada method calculateFinalSeatPrice()
        $this->assertEquals(40000, $regularWeekday->calculateFinalSeatPrice());
        $this->assertEquals(75000, $premiereWeekday->calculateFinalSeatPrice()); // (40000 * 1.5) + 15000
    }

    public function test_static_ticket_pricing_helper(): void
    {
        $this->assertEquals(7000, TicketPricingHelper::calculateServiceFee(2));
        $this->assertEquals(10000, TicketPricingHelper::calculateTax(100000));
    }
}

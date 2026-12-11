<?php

namespace App\Services;

use App\Domain\PremiereSeat;
use App\Domain\RegularSeat;
use App\Domain\TheaterSeat;
use App\Domain\TicketPricingHelper;
use App\Exceptions\TheaterBookingException;
use App\Interfaces\TicketValidatorInterface;
use App\Models\Promo;
use App\Models\Reservation;
use App\Models\ReservationSeat;
use App\Models\Schedule;
use App\Traits\CurrencyAndLogTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Materi 12 & 13: Service Layer & Integrasi Relasi Objek-Database
 * Mengorkestrasi logika bisnis reservasi tiket bioskop & teater independen.
 */
class ReservationService implements TicketValidatorInterface
{
    use CurrencyAndLogTrait;

    private const MAX_SEATS_PER_TRANSACTION = 6;

    /**
     * Factory Method untuk membentuk objek TheaterSeat (Polymorphism)
     */
    public function createSeatDomainObject(string $seatCode, string $seatType, float $basePrice, bool $isWeekend): TheaterSeat
    {
        if (strtolower($seatType) === 'premiere') {
            return new PremiereSeat($seatCode, $basePrice, $isWeekend);
        }

        return new RegularSeat($seatCode, $basePrice, $isWeekend);
    }

    public function validateBookingQuota(int $requestedSeats, int $availableSeats): bool
    {
        if ($requestedSeats < 1) {
            throw new TheaterBookingException('Minimal pemesanan adalah 1 kursi.', 'MIN_SEAT_REQUIRED');
        }

        if ($requestedSeats > self::MAX_SEATS_PER_TRANSACTION) {
            throw new TheaterBookingException(
                'Maksimal pemesanan dalam satu transaksi adalah ' . self::MAX_SEATS_PER_TRANSACTION . ' kursi.',
                'MAX_SEAT_EXCEEDED'
            );
        }

        if ($requestedSeats > $availableSeats) {
            throw new TheaterBookingException('Sisa kursi studio tidak mencukupi jumlah pesanan Anda.', 'INSUFFICIENT_SEATS');
        }

        return true;
    }

    public function generateTicketCode(int $scheduleId, string $seatNumber): string
    {
        return 'CINE-' . str_pad((string) $scheduleId, 3, '0', STR_PAD_LEFT)
            . '-' . strtoupper($seatNumber)
            . '-' . strtoupper(Str::random(5));
    }

    public function isEligibleForPromo(string $promoCode, float $subtotal): bool
    {
        $promo = Promo::where('code', strtoupper(trim($promoCode)))
            ->where('is_active', true)
            ->first();

        if (!$promo) {
            throw new TheaterBookingException("Kode promo '{$promoCode}' tidak ditemukan atau sudah tidak aktif.", 'PROMO_INVALID');
        }

        if ($promo->valid_until && now()->toDateString() > $promo->valid_until) {
            throw new TheaterBookingException("Kode promo '{$promoCode}' telah kedaluwarsa.", 'PROMO_EXPIRED');
        }

        if ($promo->quota <= 0) {
            throw new TheaterBookingException("Kuota penggunaan kode promo '{$promoCode}' sudah habis.", 'PROMO_QUOTA_EMPTY');
        }

        if ($subtotal < $promo->min_purchase) {
            throw new TheaterBookingException(
                'Minimal transaksi untuk promo ini adalah ' . $this->formatRupiah($promo->min_purchase) . '.',
                'PROMO_MIN_PURCHASE'
            );
        }

        return true;
    }

    /**
     * Menghitung simulasi rincian harga menggunakan objek RegularSeat / PremiereSeat
     */
    public function calculatePriceBreakdown(Schedule $schedule, array $selectedSeats, ?string $promoCode = null): array
    {
        $isWeekend = TicketPricingHelper::isWeekendShow($schedule->show_date);
        $seatObjects = [];
        $subtotal = 0;

        foreach ($selectedSeats as $seatCode) {
            $seatType = $this->resolveSeatTypeByRow($seatCode, $schedule->studio->premiere_rows ?? 'A,B');
            $seatObj = $this->createSeatDomainObject($seatCode, $seatType, (float) $schedule->base_price, $isWeekend);
            $seatObjects[] = $seatObj;
            $subtotal += $seatObj->calculateFinalSeatPrice();
        }

        $discount = 0;
        $appliedPromo = null;

        if (!empty($promoCode)) {
            $this->isEligibleForPromo($promoCode, $subtotal);
            $appliedPromo = Promo::where('code', strtoupper(trim($promoCode)))->first();
            $discount = round($subtotal * ($appliedPromo->discount_percent / 100), 0);
            if ($appliedPromo->max_discount > 0 && $discount > $appliedPromo->max_discount) {
                $discount = (float) $appliedPromo->max_discount;
            }
        }

        $afterDiscount = max(0, $subtotal - $discount);
        $serviceFee = TicketPricingHelper::calculateServiceFee(count($seatObjects));
        $tax = TicketPricingHelper::calculateTax($afterDiscount);
        $grandTotal = $afterDiscount + $serviceFee + $tax;

        return [
            'seat_objects'   => $seatObjects,
            'is_weekend'     => $isWeekend,
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'promo'          => $appliedPromo,
            'service_fee'    => $serviceFee,
            'tax'            => $tax,
            'grand_total'    => $grandTotal,
        ];
    }

    /**
     * Menentukan tipe kursi berdasarkan baris denah studio (misal baris A & B adalah Premiere)
     */
    public function resolveSeatTypeByRow(string $seatCode, string $premiereRowsCsv): string
    {
        $rowLetter = strtoupper(substr(trim($seatCode), 0, 1));
        $premiereRows = array_map('trim', explode(',', strtoupper($premiereRowsCsv)));
        return in_array($rowLetter, $premiereRows, true) ? 'premiere' : 'regular';
    }

    /**
     * Proses transaksi reservasi lengkap ke database dengan DB Transaction
     */
    public function createReservation(int $userId, Schedule $schedule, array $selectedSeats, ?string $promoCode = null): Reservation
    {
        $selectedSeats = array_values(array_unique(array_map(fn($s) => strtoupper(trim($s)), $selectedSeats)));

        // Ambil kursi yang sudah terpesan pada jadwal ini
        $bookedSeats = ReservationSeat::whereHas('reservation', function ($q) use ($schedule) {
            $q->where('schedule_id', $schedule->id)
              ->whereIn('status', ['paid', 'pending']);
        })->pluck('seat_number')->toArray();

        $totalCapacity = $schedule->studio->rows_count * $schedule->studio->cols_count;
        $availableCount = $totalCapacity - count($bookedSeats);

        $this->validateBookingQuota(count($selectedSeats), $availableCount);

        // Cek bentrok kursi
        $conflicts = array_intersect($selectedSeats, $bookedSeats);
        if (!empty($conflicts)) {
            throw new TheaterBookingException(
                'Kursi berikut baru saja dipesan penonton lain: ' . implode(', ', $conflicts),
                'SEAT_ALREADY_TAKEN'
            );
        }

        $breakdown = $this->calculatePriceBreakdown($schedule, $selectedSeats, $promoCode);

        return DB::transaction(function () use ($userId, $schedule, $breakdown) {
            $bookingCode = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $reservation = Reservation::create([
                'booking_code' => $bookingCode,
                'user_id'      => $userId,
                'schedule_id'  => $schedule->id,
                'promo_id'     => $breakdown['promo']?->id,
                'seat_count'   => count($breakdown['seat_objects']),
                'subtotal'     => $breakdown['subtotal'],
                'discount'     => $breakdown['discount'],
                'service_fee'  => $breakdown['service_fee'],
                'tax'          => $breakdown['tax'],
                'total_amount' => $breakdown['grand_total'],
                'status'       => 'paid',
                'checked_in_at'=> null,
            ]);

            /** @var TheaterSeat $seatObj */
            foreach ($breakdown['seat_objects'] as $seatObj) {
                ReservationSeat::create([
                    'reservation_id' => $reservation->id,
                    'seat_number'    => $seatObj->getSeatCode(),
                    'seat_type'      => strtolower($seatObj->getSeatCategoryLabel()) === 'premiere suite' ? 'premiere' : 'regular',
                    'seat_price'     => $seatObj->calculateFinalSeatPrice(),
                    'ticket_code'    => $this->generateTicketCode($schedule->id, $seatObj->getSeatCode()),
                ]);
            }

            if ($breakdown['promo']) {
                $breakdown['promo']->decrement('quota');
            }

            $this->recordTheaterLog('Reservasi Tiket Berhasil', [
                'booking_code' => $bookingCode,
                'user_id'      => $userId,
                'schedule_id'  => $schedule->id,
                'total'        => $this->formatRupiah($breakdown['grand_total']),
            ]);

            return $reservation->load(['schedule.film', 'schedule.studio', 'seats', 'promo']);
        });
    }
}

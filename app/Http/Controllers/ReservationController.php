<?php

namespace App\Http\Controllers;

use App\Domain\PremiereSeat;
use App\Domain\RegularSeat;
use App\Domain\TicketPricingHelper;
use App\Exceptions\TheaterBookingException;
use App\Models\Promo;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService
    ) {}

    /**
     * Fitur Pembeda (Unik): Denah Kursi Teater Interaktif (Regular vs Premiere Suite) + Kalkulator Tarif PBO Real-time
     */
    public function selectSeats(Schedule $schedule)
    {
        $schedule->load(['film', 'studio']);
        $bookedSeats = $schedule->getBookedSeatNumbers();
        $isWeekend = TicketPricingHelper::isWeekendShow($schedule->show_date);

        // Demonstrasi Polymorphism untuk info harga RegularSeat & PremiereSeat di halaman denah
        $sampleRegular = new RegularSeat('C1', (float) $schedule->base_price, $isWeekend);
        $samplePremiere = new PremiereSeat('A1', (float) $schedule->base_price, $isWeekend);

        $promos = Promo::where('is_active', true)
            ->where('quota', '>', 0)
            ->where('valid_until', '>=', now()->toDateString())
            ->get();

        return view('reservations.select_seats', compact(
            'schedule',
            'bookedSeats',
            'isWeekend',
            'sampleRegular',
            'samplePremiere',
            'promos'
        ));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $request->validate([
            'seats'      => ['required', 'array', 'min:1'],
            'seats.*'    => ['required', 'string', 'max:5'],
            'promo_code' => ['nullable', 'string', 'max:30'],
        ], [
            'seats.required' => 'Silakan pilih minimal 1 kursi pada denah teater.',
        ]);

        try {
            $reservation = $this->reservationService->createReservation(
                Auth::id(),
                $schedule->load('studio'),
                $request->input('seats'),
                $request->input('promo_code')
            );

            return redirect()->route('reservations.ticket', $reservation->booking_code)
                ->with('success', 'Reservasi berhasil! E-Ticket digital Anda telah diterbitkan.');
        } catch (TheaterBookingException $e) {
            return back()->withInput()->with('error', '[' . $e->getErrorCode() . '] ' . $e->getMessage());
        }
    }

    /**
     * E-Ticket Digital dengan QR Code Visual & Rincian Kelas Kursi
     */
    public function showTicket(string $bookingCode)
    {
        $reservation = Reservation::with(['user', 'schedule.film', 'schedule.studio', 'seats', 'promo'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        if (!Auth::user()->isAdmin() && $reservation->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat tiket milik akun lain.');
        }

        return view('reservations.ticket', compact('reservation'));
    }

    /**
     * Admin: Validator Check-in Tiket di Pintu Studio & Laporan Rekapitulasi Penjualan
     */
    public function report(Request $request)
    {
        $query = Reservation::with(['user', 'schedule.film', 'schedule.studio', 'seats', 'promo']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('booking_code', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reservations = $query->latest()->paginate(12)->withQueryString();

        $summary = [
            'total_transactions' => (clone $query)->where('status', 'paid')->count(),
            'total_seats_sold'   => (clone $query)->where('status', 'paid')->sum('seat_count'),
            'gross_subtotal'     => (clone $query)->where('status', 'paid')->sum('subtotal'),
            'total_discount'     => (clone $query)->where('status', 'paid')->sum('discount'),
            'net_revenue'        => (clone $query)->where('status', 'paid')->sum('total_amount'),
        ];

        return view('admin.reports.index', compact('reservations', 'summary'));
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status !== 'paid') {
            return back()->with('error', 'Tiket tidak valid atau sudah dibatalkan.');
        }

        if ($reservation->checked_in_at) {
            return back()->with('error', 'Tiket sudah pernah di-check-in pada ' . $reservation->checked_in_at->format('d M Y H:i'));
        }

        $reservation->update(['checked_in_at' => now()]);

        return back()->with('success', "Check-in berhasil untuk kode booking {$reservation->booking_code}!");
    }
}

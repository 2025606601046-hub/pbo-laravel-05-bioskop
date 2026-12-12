@extends('layouts.app')

@section('title', 'E-Ticket Digital â€” ' . $reservation->booking_code)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
            </a>
            <button onclick="window.print()" class="btn btn-outline-gold btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak E-Ticket
            </button>
        </div>

        <div class="card-cine overflow-hidden shadow-lg border-warning">
            <div class="p-4 text-dark d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #e5a93c, #c58822);">
                <div>
                    <div class="small fw-bold text-uppercase">LayarNusantara DIGITAL BOARDING PASS</div>
                    <h4 class="fw-bold mb-0">{{ $reservation->schedule->film->title }}</h4>
                </div>
                <div class="text-end">
                    <div class="small fw-semibold">KODE BOOKING</div>
                    <div class="fs-5 fw-bold">{{ $reservation->booking_code }}</div>
                </div>
            </div>

            <div class="p-4">
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="small text-secondary">Penonton</div>
                        <div class="fw-bold">{{ $reservation->user->name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-secondary">Studio / Panggung</div>
                        <div class="fw-bold">{{ $reservation->schedule->studio->name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-secondary">Tanggal & Jam</div>
                        <div class="fw-bold">{{ \Carbon\Carbon::parse($reservation->schedule->show_date)->format('d M Y') }} &bull; {{ substr($reservation->schedule->start_time, 0, 5) }} WIB</div>
                    </div>
                </div>

                <h6 class="fw-bold text-warning mb-2">Daftar Kursi & Kode Validasi Tiket:</h6>
                <div class="row g-2 mb-4">
                    @foreach($reservation->seats as $seat)
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-dark border border-secondary d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge {{ $seat->seat_type === 'premiere' ? 'badge-premiere' : 'bg-secondary' }} mb-1">
                                        KURSI {{ $seat->seat_number }} ({{ strtoupper($seat->seat_type) }})
                                    </span>
                                    <div class="small text-secondary font-monospace">{{ $seat->ticket_code }}</div>
                                    <div class="small text-light">Rp {{ number_format($seat->seat_price, 0, ',', '.') }}</div>
                                </div>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=72x72&data={{ urlencode($seat->ticket_code) }}"
                                     alt="QR {{ $seat->ticket_code }}" class="rounded bg-white p-1">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-top border-secondary pt-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">Subtotal Kursi ({{ $reservation->seat_count }} kursi)</span>
                        <span>Rp {{ number_format($reservation->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($reservation->discount > 0)
                        <div class="d-flex justify-content-between mb-1 text-success">
                            <span>Diskon Promo ({{ $reservation->promo?->code }})</span>
                            <span>- Rp {{ number_format($reservation->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">Biaya Layanan</span>
                        <span>Rp {{ number_format($reservation->service_fee, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Pajak Hiburan (10%)</span>
                        <span>Rp {{ number_format($reservation->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5 text-warning border-top border-secondary pt-2">
                        <span>TOTAL LUNAS</span>
                        <span>Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

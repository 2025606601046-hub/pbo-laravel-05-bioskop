@extends('layouts.app')

@section('title', 'Laporan Penjualan & Check-In â€” LayarNusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Laporan Rekapitulasi Reservasi & Check-In Pintu Studio</h3>
        <p class="text-secondary small mb-0">Rekap transaksi tiket, potongan promo, dan validasi kedatangan penonton</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-gold btn-sm"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-cine p-3">
            <div class="small text-secondary">Total Transaksi Lunas</div>
            <div class="fs-4 fw-bold">{{ $summary['total_transactions'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-cine p-3">
            <div class="small text-secondary">Total Kursi Terjual</div>
            <div class="fs-4 fw-bold text-info">{{ $summary['total_seats_sold'] }} Kursi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-cine p-3">
            <div class="small text-secondary">Total Diskon Promo</div>
            <div class="fs-4 fw-bold text-danger">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-cine p-3">
            <div class="small text-secondary">Pendapatan Bersih (Net + Tax)</div>
            <div class="fs-4 fw-bold text-warning">Rp {{ number_format($summary['net_revenue'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card-cine p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-secondary">Cari Kode Booking / Penonton</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="INV-... / Nama penonton">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-secondary">Dari Tanggal</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-secondary">Sampai Tanggal</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-gold w-100">Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card-cine p-3">
    <div class="table-responsive">
        <table class="table table-cine align-middle small">
            <thead>
                <tr class="text-secondary">
                    <th>Kode Booking</th>
                    <th>Penonton</th>
                    <th>Pertunjukan & Studio</th>
                    <th>Kursi</th>
                    <th>Total Bayar</th>
                    <th>Status Check-In</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td class="fw-bold text-warning">{{ $res->booking_code }}</td>
                        <td>{{ $res->user->name }}</td>
                        <td>
                            <strong>{{ $res->schedule->film->title }}</strong><br>
                            <span class="text-secondary">{{ $res->schedule->studio->name }} ({{ $res->schedule->show_date }})</span>
                        </td>
                        <td>{{ $res->seats->pluck('seat_number')->implode(', ') }}</td>
                        <td class="fw-bold">Rp {{ number_format($res->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($res->checked_in_at)
                                <span class="badge bg-info text-dark">Masuk: {{ $res->checked_in_at->format('H:i') }}</span>
                            @else
                                <span class="badge bg-secondary">Belum Hadir</span>
                            @endif
                        </td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('reservations.ticket', $res->booking_code) }}" class="btn btn-outline-gold btn-sm">Tiket</a>
                            @if(!$res->checked_in_at)
                                <form method="POST" action="{{ route('admin.reservations.checkin', $res->id) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Check-In</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $reservations->links() }}
</div>
@endsection

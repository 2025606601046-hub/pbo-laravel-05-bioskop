@extends('layouts.app')

@section('title', 'Dashboard Admin â€” LayarNusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Kurator & Operasional Teater</h3>
        <p class="text-secondary small mb-0">Ringkasan statistik pertunjukan, okupansi studio, dan penjualan tiket</p>
    </div>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-gold btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal Tayang
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Total Karya</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['total_films'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Studio/Panggung</div>
            <div class="fs-3 fw-bold">{{ $stats['total_studios'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Jadwal Aktif</div>
            <div class="fs-3 fw-bold text-info">{{ $stats['total_schedules'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Transaksi Sukses</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['total_reservations'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Tiket Terjual</div>
            <div class="fs-3 fw-bold">{{ $stats['total_tickets'] }}</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card-cine p-3">
            <div class="small text-secondary">Total Pendapatan</div>
            <div class="fs-5 fw-bold text-warning mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-cine p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Reservasi Terbaru</h5>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-gold btn-sm">Semua Laporan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-cine table-sm align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Kode Booking</th>
                            <th>Penonton</th>
                            <th>Pertunjukan</th>
                            <th>Kursi</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $res)
                            <tr>
                                <td><a href="{{ route('reservations.ticket', $res->booking_code) }}" class="text-warning text-decoration-none fw-bold">{{ $res->booking_code }}</a></td>
                                <td>{{ $res->user->name }}</td>
                                <td>{{ $res->schedule->film->title }}</td>
                                <td>{{ $res->seats->pluck('seat_number')->implode(', ') }}</td>
                                <td>Rp {{ number_format($res->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-cine p-4">
            <h5 class="fw-bold mb-3">Jadwal Tayang Mendatang</h5>
            @forelse($upcomingSchedules as $sch)
                <div class="border-bottom border-secondary pb-2 mb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $sch->film->title }}</div>
                        <div class="small text-secondary">{{ $sch->studio->name }} &bull; {{ \Carbon\Carbon::parse($sch->show_date)->format('d M') }} ({{ substr($sch->start_time, 0, 5) }})</div>
                    </div>
                    <span class="badge bg-dark border border-warning text-warning">
                        {{ count($sch->getBookedSeatNumbers()) }}/{{ $sch->studio->total_capacity }} Terisi
                    </span>
                </div>
            @empty
                <p class="text-secondary small">Belum ada jadwal mendatang.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

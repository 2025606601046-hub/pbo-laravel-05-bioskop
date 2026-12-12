@extends('layouts.app')

@section('title', 'Dashboard Penonton â€” LayarNusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Halo, {{ auth()->user()->name }}</h3>
        <p class="text-secondary small mb-0">Kelola e-ticket digital dan riwayat reservasi pertunjukan Anda</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-gold btn-sm">
        <i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket Baru
    </a>
</div>

<div class="card-cine p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-qr-code-scan text-warning me-2"></i>E-Ticket Digital Saya</h5>
    <div class="table-responsive">
        <table class="table table-cine align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Kode Booking</th>
                    <th>Film / Teater</th>
                    <th>Studio & Waktu</th>
                    <th>Nomor Kursi</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myReservations as $res)
                    <tr>
                        <td class="fw-bold text-warning">{{ $res->booking_code }}</td>
                        <td>{{ $res->schedule->film->title }}</td>
                        <td class="small">
                            {{ $res->schedule->studio->name }}<br>
                            <span class="text-secondary">{{ \Carbon\Carbon::parse($res->schedule->show_date)->format('d M Y') }} &bull; {{ substr($res->schedule->start_time, 0, 5) }}</span>
                        </td>
                        <td>
                            @foreach($res->seats as $seat)
                                <span class="badge {{ $seat->seat_type === 'premiere' ? 'badge-premiere' : 'bg-secondary' }}">
                                    {{ $seat->seat_number }}
                                </span>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($res->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($res->checked_in_at)
                                <span class="badge bg-info text-dark">Sudah Check-In</span>
                            @else
                                <span class="badge bg-success">Aktif (Paid)</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('reservations.ticket', $res->booking_code) }}" class="btn btn-outline-gold btn-sm">
                                <i class="bi bi-ticket-detailed me-1"></i>Lihat Tiket
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            Anda belum memiliki reservasi tiket. <a href="{{ route('home') }}" class="text-warning">Jelajahi jadwal tayang</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

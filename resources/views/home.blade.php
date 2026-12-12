@extends('layouts.app')

@section('title', 'LayarNusantara â€” Ruang Apresiasi Bioskop & Teater Independen')

@section('content')
<div class="card-cine p-4 p-md-5 mb-4" style="background: linear-gradient(120deg, #181c26 0%, #241922 100%);">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge badge-premiere mb-2 px-3 py-2">KURASI SINEMA & PANGGUNG INDEPENDEN</span>
            <h1 class="display-6 fw-bold mb-3">Nikmati Karya Film Indie & Pertunjukan Teater Intim</h1>
            <p class="text-secondary mb-4">
                Pilih kursi favorit Anda melalui denah studio interaktifâ€”mulai dari <strong>Regular Seat</strong> hingga
                <strong>Premiere Suite</strong> dengan akses lounge eksklusif.
            </p>
            @if($activePromos->count())
                <div class="d-flex flex-wrap gap-2">
                    @foreach($activePromos as $promo)
                        <span class="badge bg-dark border border-warning text-warning px-3 py-2">
                            <i class="bi bi-tag-fill me-1"></i>Kode: <strong>{{ $promo->code }}</strong> (Diskon {{ $promo->discount_percent }}%)
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            @guest
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg px-4">
                    <i class="bi bi-ticket-detailed me-2"></i>Pesan Tiket Sekarang
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg px-4">
                    <i class="bi bi-speedometer2 me-2"></i>Ke Dashboard Saya
                </a>
            @endguest
        </div>
    </div>
</div>

<!-- Pencarian & Filter Katalog -->
<div class="card-cine p-3 mb-4">
    <form method="GET" action="{{ route('home') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small text-secondary">Cari Judul, Sutradara, atau Genre</label>
            <input type="text" name="search" class="form-control" placeholder="Contoh: Senja, Monolog, Dokumenter..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-secondary">Kategori Pertunjukan</label>
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(['Film Indie', 'Teater Panggung', 'Dokumenter', 'Animasi Eksperimental'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-secondary">Status Tayang</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="now_showing" {{ request('status') === 'now_showing' ? 'selected' : '' }}>Sedang Tayang</option>
                <option value="coming_soon" {{ request('status') === 'coming_soon' ? 'selected' : '' }}>Segera Tayang</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-gold w-100"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Daftar Film & Jadwal -->
<div class="row g-4">
    @forelse($films as $film)
        <div class="col-md-6 col-lg-4">
            <div class="card-cine h-100 overflow-hidden d-flex flex-column">
                <div class="position-relative">
                    <img src="{{ $film->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=600&q=80' }}"
                         alt="{{ $film->title }}" class="w-100" style="height: 220px; object-fit: cover;">
                    <span class="badge position-absolute top-0 start-0 m-3 {{ $film->status === 'now_showing' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $film->status === 'now_showing' ? 'Sedang Tayang' : ($film->status === 'coming_soon' ? 'Segera Tayang' : 'Arsip') }}
                    </span>
                    <span class="badge bg-dark position-absolute top-0 end-0 m-3 border border-secondary">{{ $film->age_rating }}</span>
                </div>
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="small text-warning fw-semibold mb-1">{{ $film->category }} &bull; {{ $film->duration_minutes }} Menit</div>
                    <h5 class="fw-bold mb-1">{{ $film->title }}</h5>
                    <div class="small text-secondary mb-2">Sutradara: {{ $film->director }}</div>
                    <p class="small text-light opacity-75 flex-grow-1">{{ Str::limit($film->synopsis, 120) }}</p>

                    <div class="border-top border-secondary pt-3 mt-2">
                        <div class="small fw-semibold text-secondary mb-2">Jadwal Tersedia:</div>
                        @php
                            $upcoming = $film->schedules->where('show_date', '>=', now()->toDateString());
                        @endphp
                        @forelse($upcoming as $sch)
                            <div class="d-flex justify-content-between align-items-center bg-dark rounded p-2 mb-2 border border-secondary">
                                <div class="small">
                                    <div class="fw-bold text-white">{{ \Carbon\Carbon::parse($sch->show_date)->format('d M Y') }} &bull; {{ substr($sch->start_time, 0, 5) }}</div>
                                    <div class="text-secondary" style="font-size: 0.75rem;">{{ $sch->studio->name }} (Mulai Rp {{ number_format($sch->base_price, 0, ',', '.') }})</div>
                                </div>
                                <a href="{{ route('reservations.seats', $sch->id) }}" class="btn btn-gold btn-sm">
                                    Pilih Kursi
                                </a>
                            </div>
                        @empty
                            <div class="small text-secondary fst-italic">Belum ada jadwal aktif.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-cine p-5 text-center text-secondary">
                Tidak ada film atau pertunjukan teater yang sesuai dengan filter pencarian.
            </div>
        </div>
    @endforelse
</div>
@endsection

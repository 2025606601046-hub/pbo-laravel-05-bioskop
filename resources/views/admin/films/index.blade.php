@extends('layouts.app')

@section('title', 'Kelola Film & Teater â€” LayarNusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Katalog Film Indie & Pertunjukan Teater</h3>
    <a href="{{ route('admin.films.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Karya</a>
</div>

<div class="card-cine p-3 mb-4">
    <form method="GET" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari judul atau sutradara..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(['Film Indie', 'Teater Panggung', 'Dokumenter', 'Animasi Eksperimental'] as $c)
                    <option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="now_showing" {{ request('status') === 'now_showing' ? 'selected' : '' }}>Now Showing</option>
                <option value="coming_soon" {{ request('status') === 'coming_soon' ? 'selected' : '' }}>Coming Soon</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-gold w-100">Filter</button>
            <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card-cine p-3">
    <div class="table-responsive">
        <table class="table table-cine align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Judul</th>
                    <th>Sutradara / Kolektif</th>
                    <th>Kategori</th>
                    <th>Durasi</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($films as $film)
                    <tr>
                        <td class="fw-bold">{{ $film->title }}</td>
                        <td>{{ $film->director }}</td>
                        <td><span class="badge bg-dark border border-secondary">{{ $film->category }}</span></td>
                        <td>{{ $film->duration_minutes }} mnt</td>
                        <td>{{ $film->age_rating }}</td>
                        <td>
                            <span class="badge {{ $film->status === 'now_showing' ? 'bg-success' : ($film->status === 'coming_soon' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ $film->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.films.edit', $film->id) }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.films.destroy', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus karya ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $films->links() }}
</div>
@endsection

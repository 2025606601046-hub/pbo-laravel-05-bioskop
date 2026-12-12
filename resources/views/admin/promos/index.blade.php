@extends('layouts.app')
@section('title', 'Kelola Voucher & Promo â€” LayarNusantara')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Voucher & Kode Promo Komunitas</h3>
    <a href="{{ route('admin.promos.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Promo</a>
</div>

<div class="card-cine p-3">
    <div class="table-responsive">
        <table class="table table-cine align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Kode</th>
                    <th>Nama Promo</th>
                    <th>Diskon</th>
                    <th>Min. Transaksi</th>
                    <th>Sisa Kuota</th>
                    <th>Berlaku Hingga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($promos as $promo)
                    <tr>
                        <td class="fw-bold text-warning">{{ $promo->code }}</td>
                        <td>{{ $promo->title }}</td>
                        <td>{{ $promo->discount_percent }}% (Maks. Rp {{ number_format($promo->max_discount, 0, ',', '.') }})</td>
                        <td>Rp {{ number_format($promo->min_purchase, 0, ',', '.') }}</td>
                        <td>{{ $promo->quota }}</td>
                        <td>{{ \Carbon\Carbon::parse($promo->valid_until)->format('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $promo->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.promos.edit', $promo->id) }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus promo ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $promos->links() }}
</div>
@endsection

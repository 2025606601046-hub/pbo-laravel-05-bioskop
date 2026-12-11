@extends('layouts.app')
@section('title', 'Kelola Jadwal Tayang â€” LayarNusantara')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Jadwal Tayang & Pertunjukan</h3>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Jadwal</a>
</div>

<div class="card-cine p-3">
    <div class="table-responsive">
        <table class="table table-cine align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Film / Teater</th>
                    <th>Studio</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Harga Dasar</th>
                    <th>Okupansi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $sch)
                    <tr>
                        <td class="fw-bold">{{ $sch->film->title }}</td>
                        <td>{{ $sch->studio->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($sch->show_date)->format('d M Y') }}</td>
                        <td>{{ substr($sch->start_time, 0, 5) }}</td>
                        <td>Rp {{ number_format($sch->base_price, 0, ',', '.') }}</td>
                        <td>{{ count($sch->getBookedSeatNumbers()) }} / {{ $sch->studio->total_capacity }}</td>
                        <td>
                            <a href="{{ route('admin.schedules.edit', $sch->id) }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.schedules.destroy', $sch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $schedules->links() }}
</div>
@endsection

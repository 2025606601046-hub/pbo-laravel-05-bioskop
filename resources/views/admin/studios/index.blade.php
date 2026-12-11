@extends('layouts.app')
@section('title', 'Kelola Studio & Panggung â€” LayarNusantara')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Studio & Panggung Teater</h3>
    <a href="{{ route('admin.studios.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Studio</a>
</div>

<div class="card-cine p-3">
    <div class="table-responsive">
        <table class="table table-cine align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Nama Studio</th>
                    <th>Tipe Ruang</th>
                    <th>Dimensi Denah</th>
                    <th>Kapasitas</th>
                    <th>Baris Premiere</th>
                    <th>Audio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($studios as $studio)
                    <tr>
                        <td class="fw-bold">{{ $studio->name }}</td>
                        <td>{{ $studio->theater_type }}</td>
                        <td>{{ $studio->rows_count }} Baris &times; {{ $studio->cols_count }} Kolom</td>
                        <td><span class="badge bg-info text-dark">{{ $studio->total_capacity }} Kursi</span></td>
                        <td><span class="badge badge-premiere">{{ $studio->premiere_rows }}</span></td>
                        <td class="small">{{ $studio->sound_system }}</td>
                        <td>
                            <a href="{{ route('admin.studios.edit', $studio->id) }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.studios.destroy', $studio->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus studio ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $studios->links() }}
</div>
@endsection

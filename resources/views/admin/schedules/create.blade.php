@extends('layouts.app')
@section('title', 'Tambah Jadwal Tayang')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-cine p-4">
            <h4 class="fw-bold mb-4">Terbitkan Jadwal Tayang Baru</h4>
            <form method="POST" action="{{ route('admin.schedules.store') }}">
                @csrf
                @include('admin.schedules._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Simpan Jadwal</button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

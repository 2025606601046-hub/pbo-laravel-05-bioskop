@extends('layouts.app')
@section('title', 'Tambah Promo')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-cine p-4">
            <h4 class="fw-bold mb-4">Buat Kode Promo Baru</h4>
            <form method="POST" action="{{ route('admin.promos.store') }}">
                @csrf
                @include('admin.promos._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Simpan Promo</button>
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Studio')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-cine p-4">
            <h4 class="fw-bold mb-4">Tambah Studio / Panggung Baru</h4>
            <form method="POST" action="{{ route('admin.studios.store') }}">
                @csrf
                @include('admin.studios._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Simpan Studio</button>
                    <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Film / Teater')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-cine p-4">
            <h4 class="fw-bold mb-4">Tambah Karya Film / Pertunjukan Teater</h4>
            <form method="POST" action="{{ route('admin.films.store') }}">
                @csrf
                @include('admin.films._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Simpan Karya</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

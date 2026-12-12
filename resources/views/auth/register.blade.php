@extends('layouts.app')

@section('title', 'Registrasi Penonton â€” LayarNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card-cine p-4 p-md-5">
            <h3 class="fw-bold text-center mb-1">Daftar Akun Penonton</h3>
            <p class="text-secondary small text-center mb-4">Nikmati kemudahan reservasi kursi & tiket digital</p>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small">Kata Sandi (min. 6 karakter)</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Buat Akun</button>
            </form>
        </div>
    </div>
</div>
@endsection

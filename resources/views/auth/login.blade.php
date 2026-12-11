@extends('layouts.app')

@section('title', 'Login â€” LayarNusantara')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card-cine p-4 p-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-film text-warning fs-1"></i>
                <h3 class="fw-bold mt-2">Masuk ke LayarNusantara</h3>
                <p class="text-secondary small">Akses dashboard kurator atau pesan tiket pertunjukan</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small text-secondary" for="remember">Ingat sesi saya</label>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Masuk Sekarang</button>
            </form>

            <div class="mt-4 p-3 rounded bg-dark border border-secondary small">
                <div class="fw-bold text-warning mb-1">Akun Demo Praktikum:</div>
                <div><strong>Admin:</strong> admin@LayarNusantara.id / <code>password123</code></div>
                <div><strong>Penonton:</strong> user@LayarNusantara.id / <code>password123</code></div>
            </div>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="{{ route('register') }}" class="text-warning">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection

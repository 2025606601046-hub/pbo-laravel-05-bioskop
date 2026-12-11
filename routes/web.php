<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Katalog Film & Teater Independen
Route::get('/', [DashboardController::class, 'home'])->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Terautentikasi (Admin & User)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Alur Reservasi Denah Kursi & Tiket Digital
    Route::get('/schedules/{schedule}/seats', [ReservationController::class, 'selectSeats'])->name('reservations.seats');
    Route::post('/schedules/{schedule}/book', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/tickets/{bookingCode}', [ReservationController::class, 'showTicket'])->name('reservations.ticket');

    // Area Khusus Admin (Role: admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('films', FilmController::class)->except(['show']);
        Route::resource('studios', StudioController::class)->except(['show']);
        Route::resource('schedules', ScheduleController::class)->except(['show']);
        Route::resource('promos', PromoController::class)->except(['show']);

        Route::get('/reports', [ReservationController::class, 'report'])->name('reports.index');
        Route::post('/reservations/{reservation}/checkin', [ReservationController::class, 'checkIn'])->name('reservations.checkin');
    });
});

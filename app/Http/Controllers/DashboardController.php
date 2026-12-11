<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Promo;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $query = Film::query()->with(['schedules.studio']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('director', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $films = $query->orderByRaw("FIELD(status, 'now_showing', 'coming_soon', 'archived')")
            ->latest()
            ->get();

        $activePromos = Promo::where('is_active', true)
            ->where('quota', '>', 0)
            ->get();

        return view('home', compact('films', 'activePromos'));
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total_films'        => Film::count(),
                'total_studios'      => Studio::count(),
                'total_schedules'    => Schedule::where('show_date', '>=', now()->toDateString())->count(),
                'total_reservations' => Reservation::where('status', 'paid')->count(),
                'total_revenue'      => Reservation::where('status', 'paid')->sum('total_amount'),
                'total_tickets'      => Reservation::where('status', 'paid')->sum('seat_count'),
            ];

            $recentReservations = Reservation::with(['user', 'schedule.film', 'schedule.studio', 'seats'])
                ->latest()
                ->take(8)
                ->get();

            $upcomingSchedules = Schedule::with(['film', 'studio'])
                ->where('show_date', '>=', now()->toDateString())
                ->orderBy('show_date')
                ->orderBy('start_time')
                ->take(6)
                ->get();

            return view('admin.dashboard', compact('stats', 'recentReservations', 'upcomingSchedules'));
        }

        // Dashboard Penonton / User
        $myReservations = Reservation::with(['schedule.film', 'schedule.studio', 'seats', 'promo'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $recommendedSchedules = Schedule::with(['film', 'studio'])
            ->where('show_date', '>=', now()->toDateString())
            ->orderBy('show_date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        return view('user.dashboard', compact('myReservations', 'recommendedSchedules'));
    }
}

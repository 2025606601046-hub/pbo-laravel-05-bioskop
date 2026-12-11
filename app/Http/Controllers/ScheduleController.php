<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['film', 'studio']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('film', fn($q) => $q->where('title', 'like', "%{$s}%"));
        }

        if ($request->filled('studio_id')) {
            $query->where('studio_id', $request->studio_id);
        }

        if ($request->filled('show_date')) {
            $query->where('show_date', $request->show_date);
        }

        $schedules = $query->orderBy('show_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(10)
            ->withQueryString();

        $studios = Studio::all();

        return view('admin.schedules.index', compact('schedules', 'studios'));
    }

    public function create()
    {
        $films = Film::whereIn('status', ['now_showing', 'coming_soon'])->orderBy('title')->get();
        $studios = Studio::orderBy('name')->get();
        return view('admin.schedules.create', compact('films', 'studios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'film_id'      => ['required', 'exists:films,id'],
            'studio_id'    => ['required', 'exists:studios,id'],
            'show_date'    => ['required', 'date'],
            'start_time'   => ['required'],
            'base_price'   => ['required', 'numeric', 'min:15000'],
            'curator_note' => ['nullable', 'string', 'max:255'],
        ]);

        // Validasi bentrok jadwal di studio dan jam yang sama
        $exists = Schedule::where('studio_id', $validated['studio_id'])
            ->where('show_date', $validated['show_date'])
            ->where('start_time', $validated['start_time'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Jadwal bentrok! Studio tersebut sudah terpakai pada tanggal dan jam yang sama.');
        }

        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil diterbitkan.');
    }

    public function edit(Schedule $schedule)
    {
        $films = Film::orderBy('title')->get();
        $studios = Studio::orderBy('name')->get();
        return view('admin.schedules.edit', compact('schedule', 'films', 'studios'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'film_id'      => ['required', 'exists:films,id'],
            'studio_id'    => ['required', 'exists:studios,id'],
            'show_date'    => ['required', 'date'],
            'start_time'   => ['required'],
            'base_price'   => ['required', 'numeric', 'min:15000'],
            'curator_note' => ['nullable', 'string', 'max:255'],
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->reservations()->exists()) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah ada tiket yang dipesan.');
        }

        $schedule->delete();
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal tayang berhasil dihapus.');
    }
}

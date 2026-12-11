<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index(Request $request)
    {
        $query = Studio::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('theater_type')) {
            $query->where('theater_type', $request->theater_type);
        }

        $studios = $query->latest()->paginate(8)->withQueryString();
        return view('admin.studios.index', compact('studios'));
    }

    public function create()
    {
        return view('admin.studios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100', 'unique:studios,name'],
            'theater_type'  => ['required', 'in:Micro Cinema,Blackbox Stage,Art House Hall'],
            'rows_count'    => ['required', 'integer', 'min:3', 'max:15'],
            'cols_count'    => ['required', 'integer', 'min:4', 'max:20'],
            'premiere_rows' => ['required', 'string', 'max:50'],
            'sound_system'  => ['required', 'string', 'max:100'],
        ]);

        $validated['premiere_rows'] = strtoupper(str_replace(' ', '', $validated['premiere_rows']));
        Studio::create($validated);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio / Panggung Teater baru berhasil ditambahkan.');
    }

    public function edit(Studio $studio)
    {
        return view('admin.studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:100', 'unique:studios,name,' . $studio->id],
            'theater_type'  => ['required', 'in:Micro Cinema,Blackbox Stage,Art House Hall'],
            'rows_count'    => ['required', 'integer', 'min:3', 'max:15'],
            'cols_count'    => ['required', 'integer', 'min:4', 'max:20'],
            'premiere_rows' => ['required', 'string', 'max:50'],
            'sound_system'  => ['required', 'string', 'max:100'],
        ]);

        $validated['premiere_rows'] = strtoupper(str_replace(' ', '', $validated['premiere_rows']));
        $studio->update($validated);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Konfigurasi Studio berhasil diperbarui.');
    }

    public function destroy(Studio $studio)
    {
        if ($studio->schedules()->exists()) {
            return back()->with('error', 'Studio tidak dapat dihapus karena masih memiliki jadwal tayang.');
        }

        $studio->delete();
        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio berhasil dihapus.');
    }
}

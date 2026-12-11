<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('director', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $films = $query->latest()->paginate(8)->withQueryString();
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        return view('admin.films.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:150'],
            'director'         => ['required', 'string', 'max:120'],
            'category'         => ['required', 'in:Film Indie,Teater Panggung,Dokumenter,Animasi Eksperimental'],
            'genre'            => ['required', 'string', 'max:80'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:400'],
            'age_rating'       => ['required', 'in:SU,13+,17+,21+'],
            'synopsis'         => ['required', 'string'],
            'poster_url'       => ['nullable', 'url', 'max:255'],
            'status'           => ['required', 'in:now_showing,coming_soon,archived'],
        ]);

        Film::create($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Karya Film/Teater berhasil ditambahkan ke katalog.');
    }

    public function edit(Film $film)
    {
        return view('admin.films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:150'],
            'director'         => ['required', 'string', 'max:120'],
            'category'         => ['required', 'in:Film Indie,Teater Panggung,Dokumenter,Animasi Eksperimental'],
            'genre'            => ['required', 'string', 'max:80'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:400'],
            'age_rating'       => ['required', 'in:SU,13+,17+,21+'],
            'synopsis'         => ['required', 'string'],
            'poster_url'       => ['nullable', 'url', 'max:255'],
            'status'           => ['required', 'in:now_showing,coming_soon,archived'],
        ]);

        $film->update($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Data Film/Teater berhasil diperbarui.');
    }

    public function destroy(Film $film)
    {
        if ($film->schedules()->exists()) {
            return back()->with('error', 'Film tidak dapat dihapus karena masih memiliki jadwal tayang.');
        }

        $film->delete();
        return redirect()->route('admin.films.index')
            ->with('success', 'Film/Teater berhasil dihapus.');
    }
}

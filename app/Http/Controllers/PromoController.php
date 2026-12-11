<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $query = Promo::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('code', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%");
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $promos = $query->latest()->paginate(8)->withQueryString();
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'             => ['required', 'string', 'max:30', 'unique:promos,code'],
            'title'            => ['required', 'string', 'max:120'],
            'discount_percent' => ['required', 'integer', 'min:5', 'max:90'],
            'max_discount'     => ['required', 'numeric', 'min:0'],
            'min_purchase'     => ['required', 'numeric', 'min:0'],
            'quota'            => ['required', 'integer', 'min:1'],
            'valid_until'      => ['required', 'date'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        Promo::create($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', 'Kode promo berhasil dibuat.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'code'             => ['required', 'string', 'max:30', 'unique:promos,code,' . $promo->id],
            'title'            => ['required', 'string', 'max:120'],
            'discount_percent' => ['required', 'integer', 'min:5', 'max:90'],
            'max_discount'     => ['required', 'numeric', 'min:0'],
            'min_purchase'     => ['required', 'numeric', 'min:0'],
            'quota'            => ['required', 'integer', 'min:0'],
            'valid_until'      => ['required', 'date'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $promo->update($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('admin.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}

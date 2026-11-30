<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Support\Filter;
use App\Models\Potensi;

class PotensiController extends Controller
{
    public function index()
    {
        $potensi = Potensi::with('thumbnail')
            ->when(Filter::teks('tipe', 50), fn($q, $t) => $q->where('tipe', $t))
            ->orderByDesc('is_featured')->latest()->get();

        return view('potensi.index', compact('potensi'));
    }

    public function show(string $slug)
    {
        $item    = Potensi::with('media')->where('slug', $slug)->firstOrFail();
        $lainnya = Potensi::where('id', '!=', $item->id)->where('tipe', $item->tipe)->take(4)->get();
        return view('potensi.show', compact('item', 'lainnya'));
    }
}

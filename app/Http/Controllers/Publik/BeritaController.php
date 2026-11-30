<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Support\Filter;
use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::terbit()->with('thumbnail')
            ->when(Filter::teks('kategori', 50), fn($q, $k) => $q->where('kategori', $k))
            ->when(Filter::teks('q'), fn($q, $s) => $q->where('judul', 'like', Filter::like($s)))
            ->latest('published_at')
            ->paginate(9);

        return view('berita.index', compact('berita'));
    }

    public function show(string $slug)
    {
        $berita  = Berita::terbit()->where('slug', $slug)->with(['penulis', 'media'])->firstOrFail();
        $lainnya = Berita::terbit()->where('id', '!=', $berita->id)->latest('published_at')->take(4)->get();
        return view('berita.show', compact('berita', 'lainnya'));
    }
}

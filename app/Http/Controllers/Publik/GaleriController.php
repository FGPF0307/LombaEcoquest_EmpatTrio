<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Support\Filter;
use App\Models\Media;

class GaleriController extends Controller
{
    public function index()
    {
        // terbaru → terlama
        $galeri   = Media::with('model')->where('is_galeri', true)
            ->when(Filter::teks('kategori', 50), fn($q, $k) => $q->where('kategori_galeri', $k))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate(12);

        $kategori = Media::where('is_galeri', true)->distinct()->pluck('kategori_galeri')->filter();

        return view('galeri.index', compact('galeri', 'kategori'));
    }
}

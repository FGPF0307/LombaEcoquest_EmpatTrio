<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Umkm;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = Umkm::with(['foto', 'media'])->where('is_aktif', true)
            ->when(request('kategori'), fn($q, $k) => $q->where('kategori', $k))
            ->when(request('q'), fn($q, $s) => $q->where('nama_usaha', 'like', "%$s%"))
            ->get();

        return view('umkm.index', compact('umkm'));
    }

    public function show(string $slug)
    {
        $item = Umkm::with(['produk.foto', 'media'])->where('slug', $slug)->firstOrFail();
        return view('umkm.show', compact('item'));
    }
}

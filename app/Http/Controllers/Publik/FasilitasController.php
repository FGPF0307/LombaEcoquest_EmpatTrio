<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Support\Filter;
use App\Models\Fasilitas;

class FasilitasController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::with('media')
            ->when(Filter::teks('kategori', 50), fn($q, $k) => $q->where('kategori', $k))
            ->orderBy('kategori')->orderBy('nama')
            ->paginate(12);

        return view('fasilitas', compact('fasilitas'));
    }
}

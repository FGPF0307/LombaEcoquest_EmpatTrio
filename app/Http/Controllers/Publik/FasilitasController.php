<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;

class FasilitasController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::with('media')
            ->when(request('kategori'), fn($q, $k) => $q->where('kategori', $k))
            ->orderBy('kategori')->orderBy('nama')
            ->paginate(12);

        return view('fasilitas', compact('fasilitas'));
    }
}

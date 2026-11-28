<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Dokumen;
use App\Models\Proyek;

class TransparansiController extends Controller
{
    public function index()
    {
        return view('transparansi', [
            'apbdes'  => Apbdes::with('rincian')->latest('tahun')->get(),
            'proyek'  => Proyek::with(['progres', 'media'])->orderBy('status')->latest()->get(),
            'dokumen' => Dokumen::where('is_publik', true)->latest()->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Proyek;
use App\Models\Statistik;

class InfografikController extends Controller
{
    public function index()
    {
        $statistik = Statistik::orderBy('kategori')->orderBy('urutan')->get();
        return view('infografik.index', compact('statistik'));
    }

    public function apbdes()
    {
        $apbdes = Apbdes::with('rincian')->latest('tahun')->get();
        return view('infografik.apbdes', compact('apbdes'));
    }

    public function proyek()
    {
        $proyek = Proyek::with('media')->orderBy('status')->latest()->paginate(12);
        return view('infografik.proyek', compact('proyek'));
    }

    public function proyekDetail(string $slug)
    {
        $proyek = Proyek::with(['progres', 'media', 'pengaduan'])->where('slug', $slug)->firstOrFail();
        return view('infografik.proyek-detail', compact('proyek'));
    }
}

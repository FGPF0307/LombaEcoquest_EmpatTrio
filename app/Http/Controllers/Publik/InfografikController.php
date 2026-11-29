<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Proyek;
use App\Models\Statistik;
use App\Support\StatistikGrup;

class InfografikController extends Controller
{
    public function index()
    {
        $grup = StatistikGrup::susun(Statistik::all());

        // Tab hanya muncul kalau ada datanya
        $tab = collect(StatistikGrup::tab())
            ->filter(fn ($t, $k) => $grup->where('tab', $k)->contains(fn ($g) => $g['data']->isNotEmpty()));

        return view('infografik.index', compact('grup', 'tab'));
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

<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Proyek;

class KabarController extends Controller
{
    public function index()
    {
        return view('kabar', [
            'berita'  => Berita::terbit()->with('thumbnail')->latest('published_at')->get(),
            'agenda'  => Agenda::orderBy('tanggal_mulai')->get(),
            'apbdes'  => Apbdes::with('rincian')->latest('tahun')->get(),
            'proyek'  => Proyek::with(['progres', 'media'])->orderBy('status')->latest()->get(),
            'dokumen' => Dokumen::where('is_publik', true)->latest()->get(),
        ]);
    }

    public function show(string $slug)
    {
        $berita  = Berita::terbit()->with('media')->where('slug', $slug)->firstOrFail();
        $lainnya = Berita::terbit()->with('thumbnail')->where('id', '!=', $berita->id)->latest('published_at')->take(3)->get();
        return view('kabar-show', compact('berita', 'lainnya'));
    }
}

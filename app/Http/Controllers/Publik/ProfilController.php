<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Aparat;
use App\Models\BatasWilayah;
use App\Models\Fasilitas;
use App\Models\PengaturanDesa;
use App\Models\PenggunaanLahan;
use App\Models\RtRw;

class ProfilController extends Controller
{
    public function index()
    {
        return view('profil.index', [
            'profil' => PengaturanDesa::first(),
            'aparat' => Aparat::where('tampil_di_struktur', true)->orderBy('urutan')->get(),
            'rtrw'   => RtRw::orderBy('rw')->orderBy('rt')->get(),
            'lahan'  => PenggunaanLahan::orderBy('urutan')->get(),
            'batas'  => BatasWilayah::all(),
            'fasilitas' => Fasilitas::with('media')->orderBy('kategori')->orderBy('nama')->get(),
        ]);
    }

    public function visiMisi()
    {
        return view('profil.visi-misi', ['desa' => PengaturanDesa::first()]);
    }

    public function sejarah()
    {
        return view('profil.sejarah', [
            'desa'  => PengaturanDesa::first(),
            'lahan' => PenggunaanLahan::orderBy('urutan')->get(),
            'batas' => BatasWilayah::all(),
        ]);
    }

    public function perangkat()
    {
        return view('profil.perangkat', [
            'aparat' => Aparat::where('tampil_di_struktur', true)->orderBy('urutan')->get(),
            'rtrw'   => RtRw::orderBy('rw')->orderBy('rt')->get(),
        ]);
    }

    public function batasWilayah()
    {
        return view('profil.batas-wilayah', [
            'batas' => BatasWilayah::all(),
            'desa'  => PengaturanDesa::first(),
        ]);
    }
}

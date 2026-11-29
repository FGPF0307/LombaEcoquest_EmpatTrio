<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Aparat;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Media;
use App\Models\Pengunjung;
use App\Models\Potensi;
use App\Models\Produk;
use App\Models\RtRw;
use App\Models\Statistik;

class BerandaController extends Controller
{
    public function index()
    {
        Pengunjung::create([
            'ip_address' => request()->ip(),
            'halaman'    => '/',
            'referrer'   => request()->header('referer'),
        ]);

        $kepend = Statistik::where('kategori', 'kependudukan')->pluck('nilai', 'label');

        // Kepala desa dari data Aparat Desa (foto diunggah lewat menu Aparat Desa)
        $kades = Aparat::where('jabatan', 'like', 'Kepala Desa%')->orderBy('urutan')->first();

        return view('beranda', [
            'kades'         => $kades,
            'banner'        => Banner::where('is_aktif', true)->orderBy('urutan')->take(5)->get(),
            'totalPenduduk' => (int)($kepend->get('Total Penduduk') ?? $kepend->get('Total') ?? 0),
            'jumlahKk'      => (int)($kepend->get('Kepala Keluarga') ?? $kepend->get('KK') ?? 0),
            'jumlahRw'      => RtRw::distinct('rw')->count('rw'),
            'jumlahRt'      => RtRw::count(),
            'layanan'       => Layanan::where('is_aktif', true)->orderBy('urutan')->take(8)->get(),
            'potensi'       => Potensi::where('is_featured', true)->with('thumbnail')->take(4)->get(),
            'berita'        => Berita::terbit()->with('thumbnail')
                                ->where('kategori', '!=', 'pengumuman')
                                ->orderByDesc('is_featured')
                                ->orderByDesc('published_at')
                                ->take(4)->get(),
            'pengumuman'    => Berita::terbit()->where('kategori', 'pengumuman')
                                ->orderByDesc('published_at')->take(3)->get(),
            'agenda'        => Agenda::where('tanggal_mulai', '>=', now()->toDateString())
                                ->orderBy('tanggal_mulai')->take(3)->get(),
            'produkUmkm'    => Produk::where('is_tersedia', true)
                                ->with(['umkm', 'foto'])
                                ->orderByDesc('is_featured')
                                ->take(8)->get(),
            'galeri'        => Media::with('model')->where('is_galeri', true)
                                ->orderByDesc('created_at')->orderByDesc('id')->take(8)->get(),
        ]);
    }
}

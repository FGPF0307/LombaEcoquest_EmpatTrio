<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengaduanRequest;
use App\Models\KontakPenting;
use App\Models\Media;
use App\Models\Pengaduan;
use App\Models\Proyek;
use App\Support\Filter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $proyek = Proyek::orderBy('nama')->get();
        $kontak = KontakPenting::orderBy('urutan')->get();

        // lacak via ?kode=
        $lacak = null;
        $kode  = Filter::teks('kode', 30);   // teks biasa saja (bukan array), maks 30 karakter
        if ($kode) {
            $lacak = Pengaduan::with('tanggapan.admin')
                ->where('kode_tiket', $kode)->first();
        }

        return view('pengaduan', compact('proyek', 'kontak', 'lacak', 'kode'));
    }

    public function store(StorePengaduanRequest $request)
    {
        $data = $request->safe()->except(['honeypot', 'foto']);
        $data['kode_tiket'] = Pengaduan::generateTiket();
        $data['status']     = 'diterima';
        $data['is_anonim']  = $request->boolean('is_anonim');

        $p = Pengaduan::create($data);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('pengaduan', 'public');
                $p->media()->create([
                    'path'     => $path,
                    'is_galeri' => false,
                    'koleksi'  => 'foto',
                ]);
            }
        }

        return redirect()->route('pengaduan.show', $p->kode_tiket)
            ->with('sukses', 'Pengaduan dikirim. Simpan kode tiket: ' . $p->kode_tiket);
    }

    public function show(string $kode)
    {
        $item = Pengaduan::with('tanggapan.admin')->where('kode_tiket', $kode)->firstOrFail();
        return view('pengaduan-show', compact('item'));
    }
}

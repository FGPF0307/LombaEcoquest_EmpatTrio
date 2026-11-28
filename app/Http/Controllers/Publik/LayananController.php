<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\IsianLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        return view('layanan.index', [
            'layanan' => Layanan::where('is_aktif', true)->orderBy('urutan')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $item = Layanan::where('slug', $slug)->where('is_aktif', true)->firstOrFail();
        return view('layanan.show', compact('item'));
    }

    public function ajukan(Request $request, string $slug)
    {
        $layanan = Layanan::where('slug', $slug)->firstOrFail();
        $data    = $request->validate([
            'nama'       => 'required|string|max:100',
            'nik'        => 'nullable|string|max:16',
            'no_hp'      => 'required|string|max:20',
            'email'      => 'nullable|email',
            'alamat'     => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);
        $data['layanan_id'] = $layanan->id;
        IsianLayanan::create($data);

        return back()->with('sukses', 'Pengajuan berhasil dikirim. Petugas akan menghubungi Anda.');
    }
}

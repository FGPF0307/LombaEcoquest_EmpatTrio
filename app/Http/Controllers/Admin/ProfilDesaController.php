<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanDesa;
use Illuminate\Http\Request;

class ProfilDesaController extends Controller
{
    public function edit()
    {
        $profil = PengaturanDesa::firstOrCreate([], ['nama_desa' => 'Desa']);
        return view('admin.profil-desa.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_desa'         => 'required|string|max:150',
            'kecamatan'         => 'nullable|string|max:150',
            'kabupaten'         => 'nullable|string|max:150',
            'provinsi'          => 'nullable|string|max:150',
            'alamat_kantor'     => 'nullable|string|max:255',
            'telepon'           => 'nullable|string|max:20',
            'whatsapp'          => 'nullable|string|max:20',
            'email'             => 'nullable|email|max:255',
            'jam_layanan'       => 'nullable|string',
            'tagline'           => 'nullable|string|max:255',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'sejarah'           => 'nullable|string',
            'visi'              => 'nullable|string',
            'misi'              => 'nullable|string',
            'nama_kades'        => 'nullable|string|max:255',
            'sambutan_kades'    => 'nullable|string',
            'luas_wilayah'      => 'nullable|numeric',
            'latitude'          => 'nullable|numeric',
            'longitude'         => 'nullable|numeric',
            'instagram'         => 'nullable|string|max:255',
            'facebook'          => 'nullable|string|max:255',
            'youtube'           => 'nullable|string|max:255',
        ]);

        $profil = PengaturanDesa::firstOrCreate([], ['nama_desa' => 'Desa']);
        $profil->update($data);

        return back()->with('sukses', 'Profil desa diperbarui.');
    }
}

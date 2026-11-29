<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganisasiController extends Controller
{
    public const JENIS = [
        'pemerintahan'   => 'Pemerintahan',
        'kemasyarakatan' => 'Kemasyarakatan',
        'perempuan'      => 'Perempuan',
        'pemuda'         => 'Kepemudaan',
        'keagamaan'      => 'Keagamaan',
        'ekonomi'        => 'Ekonomi',
        'keamanan'       => 'Keamanan',
    ];

    public function index()
    {
        return view('admin.organisasi.index', [
            'organisasi' => Organisasi::orderBy('urutan')->orderBy('nama')->paginate(20),
            'jenis'      => self::JENIS,
        ]);
    }

    public function create()
    {
        return view('admin.organisasi.create', ['organisasi' => new Organisasi(), 'jenis' => self::JENIS]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['urutan'] ??= (int) Organisasi::max('urutan') + 1;
        Organisasi::create($data);

        return redirect()->route('admin.organisasi.index')->with('sukses', 'Organisasi disimpan.');
    }

    public function edit(Organisasi $organisasi)
    {
        return view('admin.organisasi.edit', ['organisasi' => $organisasi, 'jenis' => self::JENIS]);
    }

    public function update(Request $request, Organisasi $organisasi)
    {
        $data = $this->validasi($request);
        $data['urutan'] ??= $organisasi->urutan;
        $organisasi->update($data);

        return redirect()->route('admin.organisasi.index')->with('sukses', 'Organisasi diperbarui.');
    }

    public function destroy(Organisasi $organisasi)
    {
        $organisasi->delete();
        return back()->with('sukses', 'Organisasi dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'           => 'required|string|max:200',
            'singkatan'      => 'nullable|string|max:30',
            'jenis'          => ['required', Rule::in(array_keys(self::JENIS))],
            'ketua'          => 'nullable|string|max:150',
            'jumlah_anggota' => 'nullable|integer|min:0|max:100000',
            'deskripsi'      => 'nullable|string|max:2000',
            'kegiatan_rutin' => 'nullable|string|max:200',
            'urutan'         => 'nullable|integer|min:0|max:9999',
        ], [
            'nama.required'      => 'Nama organisasi wajib diisi.',
            'jumlah_anggota.min' => 'Jumlah anggota tidak boleh minus.',
        ]);
    }
}

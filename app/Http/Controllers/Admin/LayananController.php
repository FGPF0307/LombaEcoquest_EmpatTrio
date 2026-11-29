<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function index()
    {
        return view('admin.layanan.index', ['layanan' => Layanan::orderBy('urutan')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'syarat'    => 'nullable|string',
            'prosedur'  => 'nullable|string',
            'waktu'     => 'nullable|string|max:100',
            'biaya'     => 'nullable|string|max:100',
            'urutan'    => 'nullable|integer',
            'is_aktif'  => 'boolean',
        ]);
        $data['slug'] = Str::slug($data['nama']) . '-' . time();
        Layanan::create($data);
        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan disimpan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', ['layanan' => $layanan->load('isian')]);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($request->validate([
            'nama'      => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'syarat'    => 'nullable|string',
            'prosedur'  => 'nullable|string',
            'waktu'     => 'nullable|string|max:100',
            'biaya'     => 'nullable|string|max:100',
            'urutan'    => 'nullable|integer',
            'is_aktif'  => 'boolean',
        ]));
        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->isian()->delete();
        $layanan->delete();
        return back()->with('sukses', 'Layanan dihapus.');
    }
}

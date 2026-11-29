<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    public function index()
    {
        return view('admin.umkm.index', ['umkm' => Umkm::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_usaha' => 'required|string|max:200',
            'kategori'   => 'required|string|max:100',
            'pemilik'    => 'required|string|max:100',
            'no_wa'      => 'nullable|string|max:20',
            'alamat'     => 'nullable|string',
            'deskripsi'  => 'nullable|string',
            'is_aktif'   => 'boolean',
            'foto'       => 'nullable|image|max:2048',
        ]);
        $data['slug'] = Str::slug($data['nama_usaha']) . '-' . time();
        $umkm = Umkm::create($data);
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $umkm->media()->create(['path' => $file->store('umkm', 'public'), 'koleksi' => 'foto', 'mime_type' => $file->getMimeType()]);
        }
        return redirect()->route('admin.umkm.index')->with('sukses', 'UMKM disimpan.');
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $data = $request->validate([
            'nama_usaha' => 'required|string|max:200',
            'kategori'   => 'required|string|max:100',
            'pemilik'    => 'required|string|max:100',
            'no_wa'      => 'nullable|string|max:20',
            'alamat'     => 'nullable|string',
            'deskripsi'  => 'nullable|string',
            'is_aktif'   => 'boolean',
            'foto'       => 'nullable|image|max:2048',
        ]);
        $umkm->update($data);
        if ($request->hasFile('foto')) {
            $old = $umkm->foto()->first();
            if ($old) { Storage::disk('public')->delete($old->path); $old->delete(); }
            $file = $request->file('foto');
            $umkm->media()->create(['path' => $file->store('umkm', 'public'), 'koleksi' => 'foto', 'mime_type' => $file->getMimeType()]);
        }
        return redirect()->route('admin.umkm.index')->with('sukses', 'UMKM diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        $umkm->media->each(fn($m) => Storage::disk('public')->delete($m->path));
        $umkm->delete();
        return back()->with('sukses', 'UMKM dihapus.');
    }
}

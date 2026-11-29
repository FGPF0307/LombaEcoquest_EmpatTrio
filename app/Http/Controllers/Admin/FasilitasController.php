<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    public function index()
    {
        return view('admin.fasilitas.index', ['fasilitas' => Fasilitas::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.fasilitas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:200',
            'kategori'  => 'required|string|max:100',
            'jenis'     => 'required|string|max:100',
            'kondisi'   => 'nullable|string',
            'jumlah'    => 'nullable|integer',
            'alamat'    => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|max:2048',
        ]);
        $fasilitas = Fasilitas::create($data);
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fasilitas', 'public');
            $fasilitas->media()->create(['path' => $path, 'koleksi' => 'thumbnail', 'mime_type' => $request->file('foto')->getMimeType()]);
        }
        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas disimpan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:200',
            'kategori'  => 'required|string|max:100',
            'jenis'     => 'required|string|max:100',
            'kondisi'   => 'nullable|string',
            'jumlah'    => 'nullable|integer',
            'alamat'    => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|max:2048',
        ]);
        $fasilitas->update($data);
        if ($request->hasFile('foto')) {
            $old = $fasilitas->media()->where('koleksi', 'thumbnail')->first();
            if ($old) { Storage::disk('public')->delete($old->path); $old->delete(); }
            $path = $request->file('foto')->store('fasilitas', 'public');
            $fasilitas->media()->create(['path' => $path, 'koleksi' => 'thumbnail', 'mime_type' => $request->file('foto')->getMimeType()]);
        }
        return redirect()->route('admin.fasilitas.index')->with('sukses', 'Fasilitas diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        $fasilitas->media->each(fn($m) => Storage::disk('public')->delete($m->path));
        $fasilitas->delete();
        return back()->with('sukses', 'Fasilitas dihapus.');
    }
}

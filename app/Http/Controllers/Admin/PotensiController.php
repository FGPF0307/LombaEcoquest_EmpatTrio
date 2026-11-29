<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PotensiController extends Controller
{
    public function index()
    {
        return view('admin.potensi.index', ['potensi' => Potensi::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.potensi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'        => 'required|string|max:200',
            'tipe'        => 'required|string',
            'deskripsi'   => 'nullable|string',
            'lokasi'      => 'nullable|string',
            'is_featured' => 'boolean',
            'foto'        => 'nullable|image|max:2048',
        ]);
        $data['slug'] = Str::slug($data['nama']) . '-' . time();
        $p = Potensi::create($data);
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $p->media()->create(['path' => $file->store('potensi', 'public'), 'koleksi' => 'thumbnail', 'mime_type' => $file->getMimeType()]);
        }
        return redirect()->route('admin.potensi.index')->with('sukses', 'Potensi disimpan.');
    }

    public function edit(Potensi $potensi)
    {
        return view('admin.potensi.edit', compact('potensi'));
    }

    public function update(Request $request, Potensi $potensi)
    {
        $data = $request->validate([
            'nama'        => 'required|string|max:200',
            'tipe'        => 'required|string',
            'deskripsi'   => 'nullable|string',
            'lokasi'      => 'nullable|string',
            'is_featured' => 'boolean',
            'foto'        => 'nullable|image|max:2048',
        ]);
        $potensi->update($data);
        if ($request->hasFile('foto')) {
            $old = $potensi->thumbnail()->first();
            if ($old) { Storage::disk('public')->delete($old->path); $old->delete(); }
            $file = $request->file('foto');
            $potensi->media()->create(['path' => $file->store('potensi', 'public'), 'koleksi' => 'thumbnail', 'mime_type' => $file->getMimeType()]);
        }
        return redirect()->route('admin.potensi.index')->with('sukses', 'Potensi diperbarui.');
    }

    public function destroy(Potensi $potensi)
    {
        $potensi->media->each(fn($m) => Storage::disk('public')->delete($m->path));
        $potensi->delete();
        return back()->with('sukses', 'Potensi dihapus.');
    }
}

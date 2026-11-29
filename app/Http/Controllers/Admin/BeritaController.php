<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('penulis')->latest()->paginate(15);
        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori'     => 'required|in:pengumuman,pemerintahan,pembangunan,sosial,ekonomi,kesehatan,pendidikan,budaya,lingkungan,kegiatan,lainnya',
            'status'       => 'required|in:draft,terbit',
            'isi'          => 'required|string',
            'is_featured'  => 'boolean',
            'published_at' => 'nullable|date',
            'thumbnail'    => 'nullable|image|max:2048',
        ]);
        $data['slug']    = Str::slug($data['judul']) . '-' . time();
        $data['user_id'] = auth()->id();
        $berita = Berita::create($data);
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('berita', 'public');
            $berita->media()->create(['path' => $path, 'koleksi' => 'thumbnail', 'mime_type' => $request->file('thumbnail')->getMimeType()]);
        }
        return redirect()->route('admin.berita.index')->with('sukses', 'Berita berhasil disimpan.');
    }

    public function edit(Berita $beritum)
    {
        return view('admin.berita.edit', ['berita' => $beritum->load('thumbnail')]);
    }

    public function update(Request $request, Berita $beritum)
    {
        $data = $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori'     => 'required|in:pengumuman,pemerintahan,pembangunan,sosial,ekonomi,kesehatan,pendidikan,budaya,lingkungan,kegiatan,lainnya',
            'status'       => 'required|in:draft,terbit',
            'isi'          => 'required|string',
            'is_featured'  => 'boolean',
            'published_at' => 'nullable|date',
            'thumbnail'    => 'nullable|image|max:2048',
        ]);
        $beritum->update($data);
        if ($request->hasFile('thumbnail')) {
            $old = $beritum->thumbnail;
            if ($old) { Storage::disk('public')->delete($old->path); $old->delete(); }
            $path = $request->file('thumbnail')->store('berita', 'public');
            $beritum->media()->create(['path' => $path, 'koleksi' => 'thumbnail', 'mime_type' => $request->file('thumbnail')->getMimeType()]);
        }
        return redirect()->route('admin.berita.index')->with('sukses', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $beritum)
    {
        $beritum->media->each(fn($m) => Storage::disk('public')->delete($m->path));
        $beritum->delete();
        return back()->with('sukses', 'Berita dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Media::where('is_galeri', true)->latest()->paginate(20);
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto'            => 'required|array',
            'foto.*'          => 'file|mimes:jpg,jpeg,png,webp,mp4|max:20480',
            'judul'           => 'nullable|string|max:200',
            'kategori_galeri' => 'nullable|string|max:100',
        ]);
        foreach ($request->file('foto') as $file) {
            $path = $file->store('galeri', 'public');
            Media::create([
                'path'            => $path,
                'caption'         => $request->judul,
                'kategori_galeri' => $request->kategori_galeri,
                'mime_type'       => $file->getMimeType(),
                'is_galeri'       => true,
            ]);
        }
        return redirect()->route('admin.galeri.index')->with('sukses', 'Media berhasil diunggah.');
    }

    public function destroy(Media $galeri)
    {
        Storage::disk('public')->delete($galeri->path);
        $galeri->delete();
        return back()->with('sukses', 'Media dihapus.');
    }
}

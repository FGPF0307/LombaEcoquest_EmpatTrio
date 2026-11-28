<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banner.index', ['banner' => Banner::orderBy('urutan')->get()]);
    }

    public function create()
    {
        return view('admin.banner.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'      => 'required|string|max:200',
            'subjudul'   => 'nullable|string|max:255',
            'url_tujuan' => 'nullable|url',
            'urutan'     => 'nullable|integer',
            'is_aktif'   => 'boolean',
            'gambar'     => 'required|image|max:3072',
        ]);
        $data['path_gambar'] = $request->file('gambar')->store('banner', 'public');
        unset($data['gambar']);
        Banner::create($data);
        return redirect()->route('admin.banner.index')->with('sukses', 'Banner disimpan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'judul'      => 'required|string|max:200',
            'subjudul'   => 'nullable|string|max:255',
            'url_tujuan' => 'nullable|url|max:255',
            'urutan'     => 'nullable|integer',
            'gambar'     => 'required|image|max:3072',
        ]);
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['path_gambar'] = $request->file('gambar')->store('banner', 'public');
        unset($data['gambar']);
        Banner::create($data);
        return redirect()->route('admin.banner.index')->with('sukses', 'Banner disimpan.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->path_gambar);
        $banner->delete();
        return back()->with('sukses', 'Banner dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    public function index()
    {
        return view('admin.proyek.index', ['proyek' => Proyek::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.proyek.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'            => 'required|string|max:255',
            'anggaran'        => 'required|numeric',
            'status'          => 'required|string',
            'lokasi'          => 'nullable|string',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'tahun'           => 'nullable|integer|min:1900|max:2100',
            'deskripsi'       => 'nullable|string',
            'foto'            => 'nullable|array',
            'foto.*'          => 'image|max:2048',
        ]);
        $data['slug'] = Str::slug($data['nama']) . '-' . time();
        $proyek = Proyek::create($data);
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $proyek->media()->create(['path' => $file->store('proyek', 'public'), 'koleksi' => 'foto', 'mime_type' => $file->getMimeType()]);
            }
        }
        return redirect()->route('admin.proyek.index')->with('sukses', 'Proyek disimpan.');
    }

    public function edit(Proyek $proyek)
    {
        return view('admin.proyek.edit', ['proyek' => $proyek->load(['progres', 'media'])]);
    }

    public function update(Request $request, Proyek $proyek)
    {
        $proyek->update($request->validate([
            'nama'            => 'required|string|max:255',
            'anggaran'        => 'required|numeric',
            'status'          => 'required|string',
            'lokasi'          => 'nullable|string',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'tahun'           => 'nullable|integer|min:1900|max:2100',
            'deskripsi'       => 'nullable|string',
            'foto'            => 'nullable|array',
            'foto.*'          => 'image|max:2048',
        ]));
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $proyek->media()->create(['path' => $file->store('proyek', 'public'), 'koleksi' => 'foto', 'mime_type' => $file->getMimeType()]);
            }
        }
        return redirect()->route('admin.proyek.index')->with('sukses', 'Proyek diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        $proyek->media->each(fn($m) => Storage::disk('public')->delete($m->path));
        $proyek->delete();
        return back()->with('sukses', 'Proyek dihapus.');
    }

    public function tambahProgres(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'tanggal'   => 'required|date',
            'deskripsi' => 'required|string',
            'persen'    => 'required|integer|min:0|max:100',
        ]);
        $proyek->progres()->create($data);
        $persen = (int) $data['persen'];
        $proyek->update(['status' => match(true) {
            $persen === 0   => 'direncanakan',
            $persen === 100 => 'selesai',
            default         => 'berjalan',
        }]);
        return back()->with('sukses', 'Progress ditambahkan.');
    }

    public function hapusMedia(Proyek $proyek, Media $medium)
    {
        Storage::disk('public')->delete($medium->path);
        $medium->delete();
        return back()->with('sukses', 'Foto dihapus.');
    }
}

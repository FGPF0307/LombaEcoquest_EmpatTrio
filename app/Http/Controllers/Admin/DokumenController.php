<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        return view('admin.dokumen.index', ['dokumen' => Dokumen::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.dokumen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:100',
            'nomor'     => 'nullable|string|max:100',
            'tahun'     => 'required|integer',
            'is_publik' => 'boolean',
            'file'      => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);
        $data['path_file'] = $request->file('file')->store('dokumen', 'public');
        unset($data['file']);
        Dokumen::create($data);
        return redirect()->route('admin.dokumen.index')->with('sukses', 'Dokumen diunggah.');
    }

    public function edit(Dokumen $dokumen)
    {
        return view('admin.dokumen.edit', compact('dokumen'));
    }

    public function update(Request $request, Dokumen $dokumen)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:100',
            'nomor'     => 'nullable|string|max:100',
            'tahun'     => 'required|integer',
            'is_publik' => 'boolean',
            'file'      => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($dokumen->path_file);
            $data['path_file'] = $request->file('file')->store('dokumen', 'public');
        }
        unset($data['file']);
        $dokumen->update($data);
        return redirect()->route('admin.dokumen.index')->with('sukses', 'Dokumen diperbarui.');
    }

    public function destroy(Dokumen $dokumen)
    {
        Storage::disk('public')->delete($dokumen->path_file);
        $dokumen->delete();
        return back()->with('sukses', 'Dokumen dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aparat;
use App\Models\RtRw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerangkatController extends Controller
{
    public function index()
    {
        return view('admin.perangkat.index', [
            'perangkat' => Aparat::orderBy('urutan')->paginate(20),
            'rtrw'      => RtRw::orderBy('rw')->orderBy('rt')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.perangkat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:150',
            'jabatan'=> 'required|string|max:150',
            'urutan' => 'nullable|integer',
            'foto'   => 'nullable|image|max:3072',
        ]);
        $data['urutan'] = $data['urutan'] ?? 0;
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aparat', 'public');
        }
        Aparat::create($data);
        return redirect()->route('admin.perangkat.index')->with('sukses', 'Perangkat disimpan.');
    }

    public function update(Request $request, Aparat $perangkat)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:150',
            'jabatan'=> 'required|string|max:150',
            'urutan' => 'nullable|integer',
            'foto'   => 'nullable|image|max:3072',
        ]);
        $data['urutan'] = $data['urutan'] ?? $perangkat->urutan;
        if ($request->hasFile('foto')) {
            if ($perangkat->foto) {
                Storage::disk('public')->delete($perangkat->foto);
            }
            $data['foto'] = $request->file('foto')->store('aparat', 'public');
        }
        $perangkat->update($data);
        return redirect()->route('admin.perangkat.index')->with('sukses', 'Perangkat diperbarui.');
    }

    public function destroy(Aparat $perangkat)
    {
        if ($perangkat->foto) {
            Storage::disk('public')->delete($perangkat->foto);
        }
        $perangkat->delete();
        return back()->with('sukses', 'Perangkat dihapus.');
    }

    public function edit(Aparat $perangkat)
    {
        return view('admin.perangkat.edit', compact('perangkat'));
    }
}

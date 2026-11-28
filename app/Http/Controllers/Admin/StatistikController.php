<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistik;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        $statistik = Statistik::orderBy('kategori')->orderBy('urutan')->paginate(30);
        return view('admin.statistik.index', compact('statistik'));
    }

    public function create()
    {
        return view('admin.statistik.create');
    }

    public function store(Request $request)
    {
        Statistik::create($request->validate([
            'kategori' => 'required|string|max:100',
            'kelompok' => 'nullable|string|max:100',
            'label'    => 'required|string|max:150',
            'kolom'    => 'nullable|string|max:100',
            'nilai'    => 'required|numeric',
            'satuan'   => 'nullable|string|max:50',
            'tahun'    => 'required|integer',
            'urutan'   => 'nullable|integer',
        ]));
        return redirect()->route('admin.statistik.index')->with('sukses', 'Data statistik disimpan.');
    }

    public function edit(Statistik $statistik)
    {
        return view('admin.statistik.edit', compact('statistik'));
    }

    public function update(Request $request, Statistik $statistik)
    {
        $statistik->update($request->validate([
            'kategori' => 'required|string|max:100',
            'kelompok' => 'nullable|string|max:100',
            'label'    => 'required|string|max:150',
            'kolom'    => 'nullable|string|max:100',
            'nilai'    => 'required|numeric',
            'satuan'   => 'nullable|string|max:50',
            'tahun'    => 'required|integer',
            'urutan'   => 'nullable|integer',
        ]));
        return redirect()->route('admin.statistik.index')->with('sukses', 'Data statistik diperbarui.');
    }

    public function destroy(Statistik $statistik)
    {
        $statistik->delete();
        return back()->with('sukses', 'Data dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use Illuminate\Http\Request;

class ApbdesController extends Controller
{
    public function index()
    {
        return view('admin.apbdes.index', ['apbdes' => Apbdes::latest('tahun')->paginate(10)]);
    }

public function create()
{
    return view('admin.apbdes.create');
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun'               => 'required|integer|unique:apbdes,tahun',
            'keterangan'          => 'nullable|string',
            'rincian'             => 'required|array|min:1',
            'rincian.*.jenis'     => 'required|in:pendapatan,belanja',
            'rincian.*.uraian'    => 'required|string',
            'rincian.*.anggaran'  => 'required|numeric|min:0',
            'rincian.*.realisasi' => 'nullable|numeric|min:0',
        ]);

        $apbdes = Apbdes::create([
            'tahun'      => $data['tahun'],
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        foreach ($data['rincian'] as $index => $r) {
            $apbdes->rincian()->create([
                'jenis'     => $r['jenis'],
                'uraian'    => $r['uraian'],
                'anggaran'  => $r['anggaran'],
                'realisasi' => $r['realisasi'] ?? 0,
                'urutan'    => $index + 1,
            ]);
        }

        return redirect()->route('admin.apbdes.index')->with('sukses', 'APBDes berhasil disimpan.');
    }

    public function edit(Apbdes $apbde)
    {
        return view('admin.apbdes.edit', ['apbdes' => $apbde->load('rincian')]);
    }

    public function update(Request $request, Apbdes $apbde)
    {
        $data = $request->validate([
            'keterangan'          => 'nullable|string',
            'rincian'             => 'required|array|min:1',
            'rincian.*.jenis'     => 'required|in:pendapatan,belanja',
            'rincian.*.uraian'    => 'required|string',
            'rincian.*.anggaran'  => 'required|numeric|min:0',
            'rincian.*.realisasi' => 'nullable|numeric|min:0',
        ]);

        $apbde->update([
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        $apbde->rincian()->delete();
        foreach ($data['rincian'] as $index => $r) {
            $apbde->rincian()->create([
                'jenis'     => $r['jenis'],
                'uraian'    => $r['uraian'],
                'anggaran'  => $r['anggaran'],
                'realisasi' => $r['realisasi'] ?? 0,
                'urutan'    => $index + 1,
            ]);
        }

        return redirect()->route('admin.apbdes.index')->with('sukses', 'APBDes diperbarui.');
    }

    public function destroy(Apbdes $apbde)
    {
        $apbde->rincian()->delete();
        $apbde->delete();
        return back()->with('sukses', 'Data APBDes dihapus.');
    }
}

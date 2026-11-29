<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        return view('admin.pengaduan.index', ['pengaduan' => Pengaduan::latest()->paginate(20)]);
    }

    public function show(Pengaduan $pengaduan)
    {
        return view('admin.pengaduan.show', ['pengaduan' => $pengaduan->load('tanggapan.admin')]);
    }

    public function tanggapan(Request $request, Pengaduan $pengaduan)
    {
        $data = $request->validate([
            'isi'    => 'required|string',
            'status' => 'required|in:diterima,diproses,selesai,ditolak',
        ]);
        $pengaduan->tanggapan()->create(['isi' => $data['isi'], 'user_id' => auth()->id()]);
        $pengaduan->update(['status' => $data['status']]);
        return back()->with('sukses', 'Tanggapan dikirim.');
    }
}

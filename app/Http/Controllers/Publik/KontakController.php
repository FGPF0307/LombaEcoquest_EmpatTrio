<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Dokumen;
use App\Models\KontakPenting;
use App\Models\PengaturanDesa;
use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak', [
            'desa'   => PengaturanDesa::first(),
            'kontak' => KontakPenting::orderBy('urutan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email',
            'telepon' => 'nullable|string|max:20',
            'subjek'  => 'required|string|max:200',
            'isi'     => 'required|string',
        ]);
        Pesan::create($request->only('nama', 'email', 'telepon', 'subjek', 'isi'));
        return back()->with('sukses', 'Pesan berhasil dikirim. Terima kasih!');
    }

    public function dokumen()
    {
        $dokumen = Dokumen::where('is_publik', true)
            ->when(request('kategori'), fn($q, $k) => $q->where('kategori', $k))
            ->orderByDesc('tahun')->orderBy('judul')->paginate(15);
        return view('dokumen', compact('dokumen'));
    }

    public function unduh(int $id): StreamedResponse
    {
        $dok = Dokumen::where('is_publik', true)->findOrFail($id);
        $dok->increment('unduhan');
        return Storage::download($dok->path_file, basename($dok->path_file));
    }

    public function agenda()
    {
        $agenda = Agenda::orderBy('tanggal_mulai')->paginate(10);
        return view('agenda', compact('agenda'));
    }
}

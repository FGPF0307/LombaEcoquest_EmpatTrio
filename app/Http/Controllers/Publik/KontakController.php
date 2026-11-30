<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Support\Filter;
use App\Models\Agenda;
use App\Models\Dokumen;
use App\Models\KontakPenting;
use App\Models\PengaturanDesa;
use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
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
        $kembali = strtok(url()->previous(), '#') . '#kirim-pesan';

        // error bag "pesan" supaya tidak tercampur dengan error form pengaduan di halaman yang sama
        $v = Validator::make($request->all(), [
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'subjek'  => 'required|string|max:200',
            'isi'     => 'required|string|min:3|max:5000',
        ], [
            'nama.required'   => 'Nama wajib diisi.',
            'email.required'  => 'Email wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'telepon.regex'   => 'Nomor telepon hanya boleh berisi angka (boleh diawali +), 6–20 digit.',
            'subjek.required' => 'Subjek wajib diisi.',
            'isi.required'    => 'Pesan tidak boleh kosong.',
            'isi.min'         => 'Pesan terlalu pendek.',
        ]);
        if ($v->fails()) {
            return redirect()->to($kembali)->withErrors($v, 'pesan')->withInput();
        }
        Pesan::create($v->validated());

        return redirect()->to($kembali)->with('sukses_pesan', 'Pesan berhasil dikirim. Terima kasih!');
    }

    public function dokumen()
    {
        $dokumen = Dokumen::where('is_publik', true)
            ->when(Filter::teks('kategori', 50), fn($q, $k) => $q->where('kategori', $k))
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

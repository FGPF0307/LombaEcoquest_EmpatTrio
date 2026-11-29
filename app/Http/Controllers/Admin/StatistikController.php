<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistik;
use App\Support\StatistikGrup;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StatistikController extends Controller
{
    // Daftar grup & tab diambil dari config/statistik.php (sama dengan halaman Infografis)

    public function index()
    {
        $semua = Statistik::all();
        $grup  = StatistikGrup::susun($semua)->reject(fn ($g) => $g['data']->isEmpty() && ! empty($g['tidak_terdaftar']));
        $tab   = StatistikGrup::tab() + ['' => ['judul' => 'Lainnya']];

        $totalPenduduk = (float) ($semua->first(fn ($s) => $s->kategori === 'kependudukan' && $s->label === 'Total Penduduk')?->nilai ?? 0);

        return view('admin.statistik.index', compact('grup', 'tab', 'totalPenduduk'));
    }

    // Simpan semua perubahan di halaman Statistik sekaligus
    public function simpanSemua(Request $request)
    {
        $data = $request->validate([
            'data'          => 'required|array',
            'data.*.label'  => 'required|string|max:150',
            'data.*.nilai'  => 'required|numeric|min:0',
            'data.*.satuan' => 'nullable|string|max:50',
            'data.*.tahun'  => 'required|integer|min:1900|max:2100',
        ], [
            'data.*.label.required' => 'Label tidak boleh kosong.',
            'data.*.nilai.required' => 'Nilai tidak boleh kosong.',
            'data.*.nilai.numeric'  => 'Nilai harus berupa angka.',
            'data.*.nilai.min'      => 'Nilai tidak boleh minus.',
            'data.*.tahun.*'        => 'Tahun harus antara 1900–2100.',
        ])['data'];

        $diubah = 0;
        try {
            DB::transaction(function () use ($data, &$diubah) {
                $rows = Statistik::whereIn('id', array_keys($data))->get()->keyBy('id');
                foreach ($data as $id => $isi) {
                    $s = $rows->get($id);
                    if (! $s) continue;
                    $baru = [
                        'label'  => trim($isi['label']),
                        'nilai'  => (float) $isi['nilai'],
                        'satuan' => ($isi['satuan'] ?? '') !== '' ? trim($isi['satuan']) : null,
                        'tahun'  => (int) $isi['tahun'],
                    ];
                    // bandingkan nilai sebenarnya (3460 = 3460.00) supaya hanya baris yang benar-benar diubah yang disimpan
                    $sama = $s->label === $baru['label']
                        && (float) $s->nilai === $baru['nilai']
                        && ($s->satuan ?: null) === $baru['satuan']
                        && (int) $s->tahun === $baru['tahun'];
                    if ($sama) continue;
                    $s->update($baru);
                    $diubah++;
                }
            });
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['data' => 'Gagal menyimpan: ada label yang sama dua kali di satu kategori dan tahun yang sama.']);
        }

        return redirect()->route('admin.statistik.index')
            ->with('sukses', $diubah ? "{$diubah} data statistik diperbarui." : 'Tidak ada perubahan.');
    }

    public function create(Request $request)
    {
        $daftarGrup = StatistikGrup::config();
        $grupKey    = isset($daftarGrup[$request->query('grup')]) ? $request->query('grup') : null;

        return view('admin.statistik.create', [
            'grupKey'    => $grupKey,
            'grup'       => $grupKey ? $daftarGrup[$grupKey] : null,
            'daftarGrup' => $daftarGrup,
            'tab'        => StatistikGrup::tab(),
        ]);
    }

    public function store(Request $request)
    {
        $daftar = StatistikGrup::config();
        // pakai Rule::in (bukan string "in:...") karena kunci grup mengandung "|" yang dibaca Laravel sebagai pemisah aturan
        $request->validate(['grup' => ['required', Rule::in(array_keys($daftar))]]);
        $key = $request->grup;
        $cfg = $daftar[$key];
        [$kategori, $kelompok] = explode('|', $key);

        $aturan = [
            'label'  => 'required|string|max:150',
            'satuan' => 'nullable|string|max:50',
            'tahun'  => 'required|integer|min:1900|max:2100',
        ];
        // Grup matriks (mis. Sarana Pendidikan): satu baris = satu nilai per kolom
        $kolomList = $cfg['tipe'] === 'matriks' ? array_keys($cfg['kolom']) : [StatistikGrup::kolomDefault($key, $cfg)];
        foreach ($kolomList as $k) {
            $aturan['nilai.' . $k] = 'required|numeric|min:0';
        }
        $data = $request->validate($aturan, ['nilai.*.required' => 'Nilai wajib diisi.', 'nilai.*.min' => 'Nilai tidak boleh minus.']);

        $urutan = (int) Statistik::where('kategori', $kategori)->where('kelompok', $kelompok)->max('urutan') + 1;

        // Satuan per kolom matriks mengikuti data yang sudah ada (mis. guru → orang, panjang → km)
        $satuanKolom = Statistik::where('kategori', $kategori)->where('kelompok', $kelompok)
            ->whereNotNull('satuan')->pluck('satuan', 'kolom');

        try {
            DB::transaction(function () use ($data, $kolomList, $kategori, $kelompok, $urutan, $satuanKolom) {
                foreach ($kolomList as $k) {
                    Statistik::create([
                        'kategori' => $kategori,
                        'kelompok' => $kelompok,
                        'label'    => trim($data['label']),
                        'kolom'    => $k,
                        'nilai'    => $data['nilai'][$k],
                        'satuan'   => ($data['satuan'] ?? null) ?: ($satuanKolom[$k] ?? null),
                        'tahun'    => $data['tahun'],
                        'urutan'   => $urutan,
                    ]);
                }
            });
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['label' => 'Label ini sudah ada di kategori dan tahun yang sama.']);
        }

        return redirect()->to(route('admin.statistik.index') . '#grup-' . StatistikGrup::id($key))
            ->with('sukses', 'Data statistik ditambahkan.');
    }

    public function edit(Statistik $statistik)
    {
        return view('admin.statistik.edit', compact('statistik'));
    }

    public function update(Request $request, Statistik $statistik)
    {
        $statistik->update($request->validate([
            'label'  => 'required|string|max:150',
            'nilai'  => 'required|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
            'tahun'  => 'required|integer|min:1900|max:2100',
        ]));
        return redirect()->route('admin.statistik.index')->with('sukses', 'Data statistik diperbarui.');
    }

    public function destroy(Statistik $statistik)
    {
        $statistik->delete();
        return back()->with('sukses', 'Data dihapus.');
    }
}

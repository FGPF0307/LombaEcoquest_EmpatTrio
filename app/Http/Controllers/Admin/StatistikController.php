<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistik;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    /**
     * Kelompok tabel di halaman admin, urut sesuai tampilan.
     * key = "kategori|kelompok" (kelompok '*' = semua kelompok di kategori itu)
     */
    public const GRUP = [
        'kependudukan|umum'          => ['judul' => 'Ringkasan Kependudukan',       'ket' => 'Kotak ringkasan di atas grafik (tidak masuk grafik).', 'kolom' => '',       'grafik' => false],
        'kependudukan|jenis_kelamin' => ['judul' => 'Jenis Kelamin',                'ket' => 'Grafik Perbandingan Jenis Kelamin.',                   'kolom' => 'jumlah', 'grafik' => true],
        'kependudukan|rentang_umur'  => ['judul' => 'Rentang Umur',                 'ket' => 'Grafik Rentang Umur.',                                 'kolom' => 'jumlah', 'grafik' => true],
        'kependudukan|kategori_umur' => ['judul' => 'Kategori Umur',                'ket' => 'Grafik Kategori Umur.',                                'kolom' => 'jumlah', 'grafik' => true],
        'pendidikan|pendidikan'      => ['judul' => 'Tingkat Pendidikan',           'ket' => 'Grafik Tingkat Pendidikan.',                           'kolom' => 'jumlah', 'grafik' => true],
        'pekerjaan|pekerjaan'        => ['judul' => 'Mata Pencaharian',             'ket' => 'Grafik Mata Pencaharian.',                             'kolom' => 'jumlah', 'grafik' => true],
        'agama|agama'                => ['judul' => 'Agama',                        'ket' => 'Grafik Agama.',                                        'kolom' => 'jumlah', 'grafik' => true],
        'wilayah|umum'               => ['judul' => 'Data Wilayah',                 'ket' => 'Tabel di tab Wilayah.',                                'kolom' => '',       'grafik' => false],
        'wilayah|penggunaan'         => ['judul' => 'Penggunaan Lahan',             'ket' => 'Luas lahan menurut penggunaan (Ha).',                   'kolom' => '',       'grafik' => false],
        'wilayah|jalan'              => ['judul' => 'Panjang Jalan per Jenis',      'ket' => 'Grafik Panjang Jalan per Jenis (Km).',                 'kolom' => 'jumlah', 'grafik' => true],
        'wilayah|permukaan'          => ['judul' => 'Jenis Permukaan Jalan',        'ket' => 'Grafik Jenis Permukaan Jalan (Km).',                   'kolom' => 'jumlah', 'grafik' => true],
        // B. Pemerintahan
        'pemerintahan|keamanan'      => ['judul' => 'Keamanan & Linmas',            'ket' => 'Jumlah polisi, Linmas, dan pos kamling.',              'kolom' => '',       'grafik' => false],
        // D. Agama
        'agama|fasilitas_ibadah'     => ['judul' => 'Fasilitas Ibadah (Jumlah per Jenis)', 'ket' => 'Jumlah unit tempat ibadah per jenis.',           'kolom' => '',       'grafik' => false],
        'agama|nama_ibadah'          => ['judul' => 'Daftar Nama Tempat Ibadah',    'ket' => 'Nama masing-masing tempat ibadah. Label = nama, Satuan = jenis (Masjid/Mushola/dll).',  'kolom' => '',       'grafik' => false],
        // E. Pendidikan
        'pendidikan|sekolah_negeri'  => ['judul' => 'Sekolah Negeri per Jenjang',   'ket' => 'Jumlah sekolah, guru, murid, dan kelas (negeri).',     'kolom' => '',       'grafik' => false],
        'pendidikan|sekolah_swasta'  => ['judul' => 'Sekolah Swasta per Jenjang',   'ket' => 'Jumlah sekolah, guru, murid, dan kelas (swasta).',     'kolom' => '',       'grafik' => false],
        'pendidikan|non_formal'      => ['judul' => 'Lembaga Pendidikan Non-Formal','ket' => 'Lembaga pendidikan non-formal dan jumlah murid.',      'kolom' => '',       'grafik' => false],
        'pendidikan|luar_sekolah'    => ['judul' => 'Pendidikan Luar Sekolah',      'ket' => 'Paket A, B, C dan peserta kejar paket.',               'kolom' => '',       'grafik' => false],
        // F. Kesehatan
        'kesehatan|fasilitas'        => ['judul' => 'Fasilitas Kesehatan',          'ket' => 'Jumlah unit fasilitas kesehatan di desa.',             'kolom' => '',       'grafik' => false],
        'kesehatan|tenaga'           => ['judul' => 'Tenaga Kesehatan',             'ket' => 'Grafik Jumlah Tenaga Kesehatan.',                      'kolom' => 'jumlah', 'grafik' => true],
        'kesehatan|imunisasi'        => ['judul' => 'Imunisasi & Gizi Balita',      'ket' => 'Data imunisasi bayi dan status gizi balita.',          'kolom' => '',       'grafik' => false],
        'kesehatan|sanitasi'         => ['judul' => 'Sanitasi & Air Bersih',        'ket' => 'Sumber air bersih, jenis rumah, jamban, bahan bakar.', 'kolom' => '',       'grafik' => false],
        'kesehatan|kb'               => ['judul' => 'Program KB & Pasangan Usia Subur', 'ket' => 'Data peserta KB aktif dan pasangan usia subur.',   'kolom' => '',       'grafik' => false],
        // G. Pertanian & Peternakan
        'pertanian|pengairan'        => ['judul' => 'Pengairan Sawah',              'ket' => 'Luas dan jenis pengairan sawah (Ha).',                 'kolom' => '',       'grafik' => false],
        'pertanian|produksi'         => ['judul' => 'Luas Panen & Produksi',        'ket' => 'Luas panen dan produksi komoditas pertanian.',         'kolom' => '',       'grafik' => false],
        'pertanian|kelompok_tani'    => ['judul' => 'Kelompok Tani',                'ket' => 'Jumlah kelompok tani dan anggota aktif.',              'kolom' => '',       'grafik' => false],
        'pertanian|ternak'           => ['judul' => 'Populasi Ternak Besar',        'ket' => 'Grafik Populasi Ternak Besar (Sapi, Kerbau, Kambing).','kolom' => 'jumlah', 'grafik' => true],
        'pertanian|unggas'           => ['judul' => 'Populasi Unggas',              'ket' => 'Grafik Populasi Unggas (Ayam, Itik, Puyuh).',          'kolom' => 'jumlah', 'grafik' => true],
        // H. Ekonomi
        'ekonomi|industri_besar'     => ['judul' => 'Industri Menengah/Besar',      'ket' => 'Grafik Jumlah Unit Industri Menengah/Besar per Jenis.','kolom' => 'jumlah', 'grafik' => true],
        'ekonomi|industri_kecil'     => ['judul' => 'Industri Kecil & Kerajinan',   'ket' => 'Grafik Industri Kecil dan Kerajinan Rumah Tangga.',   'kolom' => 'jumlah', 'grafik' => true],
        'ekonomi|keuangan'           => ['judul' => 'Lembaga Keuangan',             'ket' => 'Grafik Jumlah Lembaga Keuangan di Desa.',              'kolom' => 'jumlah', 'grafik' => true],
        'ekonomi|perdagangan'        => ['judul' => 'Sarana Perdagangan',           'ket' => 'Grafik Jumlah Sarana Perdagangan.',                    'kolom' => 'jumlah', 'grafik' => true],
        'ekonomi|pajak_listrik'      => ['judul' => 'Penerimaan PBB & Listrik',     'ket' => 'Penerimaan PBB dan penggunaan listrik rumah tangga.',  'kolom' => '',       'grafik' => false],
    ];

    public function index()
    {
        $semua = Statistik::orderBy('urutan')->orderBy('id')->get();

        // Kelompokkan sesuai GRUP; yang tidak dikenal masuk ke grup "Lainnya"
        $grup = collect(self::GRUP)->map(fn ($g, $key) => $g + [
            'key'  => $key,
            'data' => $semua->filter(fn ($s) => "{$s->kategori}|{$s->kelompok}" === $key)->values(),
        ]);
        $lain = $semua->reject(fn ($s) => isset(self::GRUP["{$s->kategori}|{$s->kelompok}"]));
        foreach ($lain->groupBy(fn ($s) => "{$s->kategori}|{$s->kelompok}") as $key => $rows) {
            $grup[$key] = ['judul' => 'Lainnya: ' . str_replace('|', ' / ', $key), 'ket' => '', 'kolom' => $rows->first()->kolom, 'grafik' => false, 'key' => $key, 'data' => $rows->values()];
        }

        $totalPenduduk = (float) ($semua->first(fn ($s) => $s->kategori === 'kependudukan' && $s->label === 'Total Penduduk')?->nilai ?? 0);

        return view('admin.statistik.index', compact('grup', 'totalPenduduk'));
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
        $key  = $request->query('grup');
        $grup = self::GRUP[$key] ?? null;
        return view('admin.statistik.create', ['grupKey' => $grup ? $key : null, 'grup' => $grup, 'daftarGrup' => self::GRUP]);
    }

    public function store(Request $request)
    {
        $request->validate(['grup' => 'required|in:' . implode(',', array_keys(self::GRUP))]);
        [$kategori, $kelompok] = explode('|', $request->grup);

        $data = $request->validate([
            'label'  => 'required|string|max:150',
            'nilai'  => 'required|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
            'tahun'  => 'required|integer|min:1900|max:2100',
        ]);
        $data += [
            'kategori' => $kategori,
            'kelompok' => $kelompok,
            'kolom'    => self::GRUP[$request->grup]['kolom'],
            'urutan'   => (int) Statistik::where('kategori', $kategori)->where('kelompok', $kelompok)->max('urutan') + 1,
        ];

        try {
            Statistik::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['label' => 'Label ini sudah ada di kategori dan tahun yang sama.']);
        }
        return redirect()->route('admin.statistik.index')->with('sukses', 'Data statistik ditambahkan.');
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

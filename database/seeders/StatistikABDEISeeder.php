<?php

namespace Database\Seeders;

use App\Models\Statistik;
use Illuminate\Database\Seeder;

/**
 * Data dummy statistik tambahan:
 * A. Wilayah (penggunaan lahan, jalan, permukaan)
 * B. Pemerintahan (keamanan & Linmas)
 * D. Agama (fasilitas ibadah)
 * E. Pendidikan (sekolah negeri/swasta, non-formal, luar sekolah)
 *
 * Aman dijalankan berulang: php artisan db:seed --class=StatistikABDEISeeder
 */
class StatistikABDEISeeder extends Seeder
{
    public const TAHUN = 2026;

    public function run(): void
    {
        $data = [
            // ── A. WILAYAH (tambahan) ─────────────────────────────────────────

            // Penggunaan Lahan
            ['wilayah', 'penggunaan', '', null, [
                'Pemukiman / Perumahan'  => [62.50,  'Ha'],
                'Persawahan'             => [80.00,  'Ha'],
                'Perkebunan'             => [14.00,  'Ha'],
                'Pekarangan'             => [10.50,  'Ha'],
                'Taman / Ruang Hijau'    => [3.00,   'Ha'],
                'Perkantoran'            => [2.00,   'Ha'],
                'Pemakaman / Kuburan'    => [1.50,   'Ha'],
                'Prasarana Umum Lainnya' => [11.00,  'Ha'],
            ]],

            // Panjang Jalan per Jenis (Km)
            ['wilayah', 'jalan', 'jumlah', 'Km', [
                'Jalan Desa'          => 8.4,
                'Jalan Antar Desa'    => 3.2,
                'Jalan Kabupaten'     => 2.1,
                'Jalan Provinsi'      => 0.0,
                'Jalan Negara'        => 0.0,
            ]],

            // Jenis Permukaan Jalan (Km)
            ['wilayah', 'permukaan', 'jumlah', 'Km', [
                'Aspal'    => 5.8,
                'Makadam'  => 2.4,
                'Tanah'    => 3.1,
                'Sirtu'    => 1.6,
                'Beton'    => 0.8,
            ]],

            // ── B. PEMERINTAHAN ───────────────────────────────────────────────

            // Keamanan & Linmas
            ['pemerintahan', 'keamanan', '', null, [
                'Jumlah Polisi (domisili desa)'  => [2,   'orang'],
                'Jumlah Anggota Linmas'          => [24,  'orang'],
                'Jumlah Pos Kamling'             => [8,   'unit'],
                'Jumlah Hansip/Satpam'           => [6,   'orang'],
            ]],

            // ── D. AGAMA ──────────────────────────────────────────────────────

            // Fasilitas Ibadah
            ['agama', 'fasilitas_ibadah', '', null, [
                'Masjid'          => [4,   'unit'],
                'Mushola/Langgar' => [8,   'unit'],
                'Gereja Protestan'=> [2,   'unit'],
                'Gereja Katolik'  => [1,   'unit'],
                'Pura'            => [0,   'unit'],
                'Vihara'          => [0,   'unit'],
                'Klenteng'        => [0,   'unit'],
            ]],

            // Nama Tempat Ibadah (label=nama, satuan=jenis, nilai=1 placeholder)
            ['agama', 'nama_ibadah', '', null, [
                'Masjid Al-Ikhlas'          => [1, 'Masjid'],
                'Masjid Nurul Huda'         => [1, 'Masjid'],
                'Masjid Baiturrohman'       => [1, 'Masjid'],
                'Masjid Al-Hidayah'         => [1, 'Masjid'],
                'Mushola Al-Barokah'        => [1, 'Mushola'],
                'Mushola Ar-Rohman'         => [1, 'Mushola'],
                'Mushola Nurul Iman'        => [1, 'Mushola'],
                'Mushola Al-Falah'          => [1, 'Mushola'],
                'Mushola Darul Hikmah'      => [1, 'Mushola'],
                'Mushola Al-Munawaroh'      => [1, 'Mushola'],
                'Mushola At-Taqwa'          => [1, 'Mushola'],
                'Mushola Miftahul Jannah'   => [1, 'Mushola'],
                'Gereja GPIB Bethania'      => [1, 'Gereja Protestan'],
                'Gereja GKI Marga Mulya'    => [1, 'Gereja Protestan'],
                'Gereja Katolik St. Maria'  => [1, 'Gereja Katolik'],
            ]],

            // ── E. PENDIDIKAN ─────────────────────────────────────────────────

            // Sekolah Negeri per Jenjang
            ['pendidikan', 'sekolah_negeri', '', null, [
                'SD/MI — sekolah'     => [2,    'unit'],
                'SD/MI — guru'        => [24,   'orang'],
                'SD/MI — murid'       => [480,  'siswa'],
                'SD/MI — kelas'       => [12,   'kelas'],
                'SMP/MTs — sekolah'   => [1,    'unit'],
                'SMP/MTs — guru'      => [18,   'orang'],
                'SMP/MTs — murid'     => [320,  'siswa'],
                'SMP/MTs — kelas'     => [9,    'kelas'],
                'SMA/SMK — sekolah'   => [0,    'unit'],
                'SMA/SMK — guru'      => [0,    'orang'],
                'SMA/SMK — murid'     => [0,    'siswa'],
                'SMA/SMK — kelas'     => [0,    'kelas'],
                'Perguruan Tinggi'    => [0,    'unit'],
            ]],

            // Sekolah Swasta per Jenjang
            ['pendidikan', 'sekolah_swasta', '', null, [
                'SD/MI — sekolah'     => [1,    'unit'],
                'SD/MI — guru'        => [10,   'orang'],
                'SD/MI — murid'       => [180,  'siswa'],
                'SD/MI — kelas'       => [6,    'kelas'],
                'SMP/MTs — sekolah'   => [1,    'unit'],
                'SMP/MTs — guru'      => [12,   'orang'],
                'SMP/MTs — murid'     => [210,  'siswa'],
                'SMP/MTs — kelas'     => [6,    'kelas'],
                'SMA/SMK — sekolah'   => [1,    'unit'],
                'SMA/SMK — guru'      => [20,   'orang'],
                'SMA/SMK — murid'     => [340,  'siswa'],
                'SMA/SMK — kelas'     => [9,    'kelas'],
                'Perguruan Tinggi'    => [0,    'unit'],
            ]],

            // Lembaga Pendidikan Non-Formal
            ['pendidikan', 'non_formal', '', null, [
                'Kursus Bahasa'       => [1,   'lembaga'],
                'Kursus Komputer'     => [1,   'lembaga'],
                'Kursus Menjahit'     => [2,   'lembaga'],
                'Kursus Kecantikan'   => [1,   'lembaga'],
                'Kursus Montir'       => [1,   'lembaga'],
                'Kursus Elektronik'   => [0,   'lembaga'],
                'Lainnya'             => [2,   'lembaga'],
            ]],

            // Pendidikan Luar Sekolah (Kejar Paket)
            ['pendidikan', 'luar_sekolah', '', null, [
                'Kejar Paket A — kelompok' => [1,   'kelompok'],
                'Kejar Paket A — peserta'  => [18,  'orang'],
                'Kejar Paket B — kelompok' => [2,   'kelompok'],
                'Kejar Paket B — peserta'  => [34,  'orang'],
                'Kejar Paket C — kelompok' => [1,   'kelompok'],
                'Kejar Paket C — peserta'  => [22,  'orang'],
            ]],
        ];

        foreach ($data as [$kategori, $kelompok, $kolom, $satuan, $rows]) {
            $urutan = 1;
            foreach ($rows as $label => $nilai) {
                [$nilai, $sat] = is_array($nilai) ? $nilai : [$nilai, $satuan];
                Statistik::updateOrCreate(
                    ['kategori' => $kategori, 'kelompok' => $kelompok, 'label' => $label, 'kolom' => $kolom, 'tahun' => self::TAHUN],
                    ['nilai' => $nilai, 'satuan' => $sat, 'urutan' => $urutan++],
                );
            }
        }
    }
}

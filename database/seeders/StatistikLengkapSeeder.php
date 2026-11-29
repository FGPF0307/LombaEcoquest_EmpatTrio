<?php

namespace Database\Seeders;

use App\Models\Statistik;
use Illuminate\Database\Seeder;

/**
 * Data dummy statistik tambahan: pernikahan/perceraian, sarana pendidikan,
 * fasilitas ibadah, kesehatan, pertanian & peternakan, ekonomi, infrastruktur.
 * Struktur grup mengikuti config/statistik.php.
 *
 * Aman dijalankan berulang: php artisan db:seed --class=StatistikLengkapSeeder
 */
class StatistikLengkapSeeder extends Seeder
{
    public const TAHUN = 2026;

    public function run(): void
    {
        // [kategori, kelompok, satuan default, [label => nilai | [nilai, satuan]]]
        $tunggal = [
            ['kependudukan', 'perkawinan', 'peristiwa', [
                'Pernikahan' => 58,
                'Perceraian' => 6,
            ]],
            ['sarana_pendidikan', 'nonformal', 'lembaga', [
                'Kursus Bahasa'      => 2,
                'Kursus Komputer'    => 2,
                'Kursus Menjahit'    => 1,
                'Kursus Kecantikan'  => 1,
                'Kursus Montir'      => 1,
                'Kursus Elektronik'  => 1,
                'Lainnya'            => 1,
            ]],
            ['sarana_pendidikan', 'luar_sekolah', 'peserta', [
                'Paket A (setara SD)'  => 12,
                'Paket B (setara SMP)' => 25,
                'Paket C (setara SMA)' => 41,
            ]],
            ['agama', 'tempat_ibadah', 'unit', [
                'Masjid'           => 4,
                'Musholla / Surau' => 7,
                'Gereja Katolik'   => 2,
                'Gereja Protestan' => 3,
                'Pura'             => 1,
                'Vihara'           => 1,
            ]],

            // ===== KESEHATAN =====
            ['kesehatan', 'fasilitas', 'unit', [
                'Rumah Sakit'               => 0,
                'Puskesmas'                 => 0,
                'Puskesmas Pembantu (Pustu)'=> 1,
                'Praktik Dokter'            => 1,
                'Praktik Bidan'             => 3,
                'Posyandu'                  => 6,
                'Apotek'                    => 2,
            ]],
            ['kesehatan', 'tenaga', 'orang', [
                'Dokter'       => 1,
                'Bidan'        => 4,
                'Perawat'      => 5,
                'Dukun Bayi'   => 2,
            ]],
            ['kesehatan', 'imunisasi', 'bayi', [
                'BCG'          => 96,
                'Hepatitis B'  => 95,
                'Polio'        => 94,
                'DPT-HB-Hib'   => 92,
                'Campak / MR'  => 88,
            ]],
            ['kesehatan', 'gizi_balita', 'balita', [      // total = jumlah balita (560)
                'Gizi Baik'   => 488,
                'Gizi Kurang' => 42,
                'Gizi Buruk'  => 6,
                'Gizi Lebih'  => 24,
            ]],
            ['kesehatan', 'air_bersih', 'KK', [           // total = jumlah KK (1.920)
                'PDAM / Perpipaan' => 420,
                'Sumur Gali'       => 860,
                'Sumur Bor'        => 410,
                'Mata Air'         => 130,
                'Air Hujan'        => 100,
            ]],
            ['kesehatan', 'jenis_rumah', 'unit', [
                'Permanen'       => 1120,
                'Semi Permanen'  => 610,
                'Non Permanen'   => 190,
            ]],
            ['kesehatan', 'jamban', 'KK', [
                'Jamban Sendiri (Leher Angsa)' => 1460,
                'Jamban Bersama'               => 280,
                'Cubluk / Cemplung'            => 120,
                'Tidak Punya Jamban'           => 60,
            ]],
            ['kesehatan', 'bahan_bakar', 'KK', [
                'LPG'          => 1530,
                'Kayu Bakar'   => 340,
                'Minyak Tanah' => 30,
                'Listrik'      => 20,
            ]],
            ['kesehatan', 'kb', 'akseptor', [            // total = peserta KB aktif (920)
                'Suntik'    => 412,
                'Pil'       => 236,
                'Implan'    => 128,
                'IUD'       => 84,
                'Kondom'    => 41,
                'MOW / MOP' => 19,
            ]],
            ['kesehatan', 'pus', 'pasangan', [
                'Jumlah Pasangan Usia Subur' => 1340,
                'Peserta KB Aktif'           => 920,
                'Bukan Peserta KB'           => 420,
            ]],

            // ===== PERTANIAN & PETERNAKAN =====
            ['pertanian', 'pengairan_sawah', 'Ha', [
                'Irigasi Teknis'          => 18.5,
                'Irigasi Setengah Teknis' => 22.0,
                'Irigasi Sederhana'       => 14.5,
                'Tadah Hujan'             => 25.0,
            ]],
            ['pertanian', 'kelompok_tani', '', [
                'Kelompok Tani'                  => [9, 'kelompok'],
                'Anggota Kelompok Tani'          => [286, 'orang'],
                'Gabungan Kelompok Tani (Gapoktan)' => [1, 'gapoktan'],
                'Kelompok Wanita Tani (KWT)'     => [3, 'kelompok'],
            ]],
            ['pertanian', 'ternak', 'ekor', [
                'Sapi'    => 214,
                'Kerbau'  => 18,
                'Kambing' => 362,
                'Domba'   => 45,
                'Babi'    => 120,
            ]],
            ['pertanian', 'unggas', 'ekor', [
                'Ayam Kampung' => 6450,
                'Ayam Ras'     => 12000,
                'Itik'         => 1380,
                'Puyuh'        => 2400,
            ]],

            // ===== EKONOMI =====
            ['ekonomi', 'industri_besar', 'unit usaha', [
                'Makanan & Minuman' => 2,
                'Tekstil'           => 0,
                'Kayu'              => 1,
                'Kertas'            => 0,
                'Kimia'             => 0,
                'Logam'             => 0,
                'Lainnya'           => 1,
            ]],
            ['ekonomi', 'industri_kecil', 'unit usaha', [
                'Makanan Olahan'         => 27,
                'Anyaman (Rotan/Bambu)'  => 14,
                'Kerajinan Kayu'         => 9,
                'Kain / Tenun'           => 6,
                'Kerajinan Kulit'        => 2,
                'Lainnya'                => 5,
            ]],
            ['ekonomi', 'lembaga_keuangan', 'unit', [
                'Bank'                      => 1,
                'BPR'                       => 1,
                'KUD'                       => 1,
                'Koperasi Simpan Pinjam'    => 3,
                'Pegadaian'                 => 0,
            ]],
            ['ekonomi', 'perdagangan', 'unit', [
                'Pasar Modern / Minimarket' => 2,
                'Pasar Tradisional'         => 1,
                'Pasar Tanpa Bangunan'      => 2,
                'Toko / Kios / Warung'      => 86,
            ]],

            // ===== INFRASTRUKTUR =====
            ['infrastruktur', 'permukaan_jalan', 'km', [   // total = panjang seluruh jalan (36,8 km)
                'Aspal'   => 15.6,
                'Beton'   => 4.2,
                'Makadam' => 6.5,
                'Sirtu'   => 5.0,
                'Tanah'   => 5.5,
            ]],
        ];

        // [kategori, kelompok, [kolom => satuan], [label => [kolom => nilai]]]
        $matriks = [
            ['sarana_pendidikan', 'sekolah', ['negeri' => 'sekolah', 'swasta' => 'sekolah', 'ruang_kelas' => 'ruang', 'guru' => 'orang', 'murid' => 'orang'], [
                'PAUD / TK'    => ['negeri' => 1, 'swasta' => 2, 'ruang_kelas' => 8,  'guru' => 12, 'murid' => 165],
                'SD / MI'      => ['negeri' => 2, 'swasta' => 1, 'ruang_kelas' => 21, 'guru' => 34, 'murid' => 612],
                'SMP / MTs'    => ['negeri' => 1, 'swasta' => 1, 'ruang_kelas' => 12, 'guru' => 26, 'murid' => 388],
                'SMA / SMK / MA' => ['negeri' => 0, 'swasta' => 1, 'ruang_kelas' => 6, 'guru' => 14, 'murid' => 142],
            ]],
            ['pertanian', 'panen', ['luas_panen' => 'Ha', 'produksi' => 'Ton'], [
                'Padi'              => ['luas_panen' => 152.0, 'produksi' => 760.0],
                'Jagung'            => ['luas_panen' => 24.5,  'produksi' => 122.5],
                'Ketela / Ubi Kayu' => ['luas_panen' => 12.0,  'produksi' => 216.0],
                'Sayuran'           => ['luas_panen' => 8.5,   'produksi' => 68.0],
                'Buah-buahan'       => ['luas_panen' => 15.0,  'produksi' => 135.0],
            ]],
            ['infrastruktur', 'jalan', ['panjang' => 'km', 'baik' => 'km', 'rusak' => 'km'], [
                'Jalan Desa'      => ['panjang' => 18.4, 'baik' => 11.2, 'rusak' => 7.2],
                'Jalan Antar Desa'=> ['panjang' => 7.6,  'baik' => 5.1,  'rusak' => 2.5],
                'Jalan Kabupaten' => ['panjang' => 5.2,  'baik' => 4.0,  'rusak' => 1.2],
                'Jalan Provinsi'  => ['panjang' => 3.5,  'baik' => 3.1,  'rusak' => 0.4],
                'Jalan Negara'    => ['panjang' => 2.1,  'baik' => 2.1,  'rusak' => 0.0],
            ]],
        ];

        foreach ($tunggal as [$kategori, $kelompok, $satuan, $rows]) {
            $urutan = 1;
            foreach ($rows as $label => $nilai) {
                [$nilai, $sat] = is_array($nilai) ? $nilai : [$nilai, $satuan];
                $this->simpan($kategori, $kelompok, $label, 'jumlah', $nilai, $sat, $urutan++);
            }
        }

        foreach ($matriks as [$kategori, $kelompok, $satuanKolom, $rows]) {
            $urutan = 1;
            foreach ($rows as $label => $kolomNilai) {
                foreach ($kolomNilai as $kolom => $nilai) {
                    $this->simpan($kategori, $kelompok, $label, $kolom, $nilai, $satuanKolom[$kolom], $urutan);
                }
                $urutan++;
            }
        }
    }

    private function simpan(string $kategori, string $kelompok, string $label, string $kolom, float|int $nilai, ?string $satuan, int $urutan): void
    {
        Statistik::updateOrCreate(
            ['kategori' => $kategori, 'kelompok' => $kelompok, 'label' => $label, 'kolom' => $kolom, 'tahun' => self::TAHUN],
            ['nilai' => $nilai, 'satuan' => $satuan ?: null, 'urutan' => $urutan],
        );
    }
}

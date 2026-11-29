<?php

namespace Database\Seeders;

use App\Models\Statistik;
use Illuminate\Database\Seeder;

/**
 * Data dummy statistik F (Kesehatan), G (Pertanian & Peternakan), H (Ekonomi).
 * Sesuai format IIT Challenge 2026.
 *
 * Aman dijalankan berulang: php artisan db:seed --class=StatistikFGHSeeder
 */
class StatistikFGHSeeder extends Seeder
{
    public const TAHUN = 2026;

    public function run(): void
    {
        $data = [
            // ── F. KESEHATAN ──────────────────────────────────────────────────

            // Fasilitas Kesehatan (jumlah unit)
            ['kesehatan', 'fasilitas', '', null, [
                'Rumah Sakit'           => [0,  'unit'],
                'Puskesmas'             => [0,  'unit'],
                'Puskesmas Pembantu'    => [1,  'unit'],
                'Praktik Dokter'        => [1,  'unit'],
                'Praktik Bidan'         => [2,  'unit'],
                'Posyandu'              => [6,  'unit'],
                'Apotek'                => [1,  'unit'],
            ]],

            // Tenaga Kesehatan
            ['kesehatan', 'tenaga', 'jumlah', 'orang', [
                'Dokter'    => 1,
                'Bidan'     => 3,
                'Perawat'   => 4,
                'Dukun Bayi'=> 2,
            ]],

            // Imunisasi & Gizi Balita
            ['kesehatan', 'imunisasi', '', null, [
                'Bayi diimunisasi lengkap' => [142, 'bayi'],
                'Balita gizi baik'          => [310, 'balita'],
                'Balita gizi kurang'        => [18,  'balita'],
                'Balita gizi buruk'         => [2,   'balita'],
            ]],

            // Sanitasi & Air Bersih
            ['kesehatan', 'sanitasi', '', null, [
                'Air sumur'                     => [820,  'KK'],
                'Air PDAM/perpipaan'            => [680,  'KK'],
                'Air sungai/hujan'              => [420,  'KK'],
                'Rumah permanen'                => [1120, 'unit'],
                'Rumah semi permanen'           => [580,  'unit'],
                'Rumah darurat'                 => [220,  'unit'],
                'Jamban sendiri'                => [1480, 'KK'],
                'Jamban umum/bersama'           => [220,  'KK'],
                'Tanpa jamban'                  => [220,  'KK'],
                'Bahan bakar gas/LPG'           => [1340, 'KK'],
                'Bahan bakar kayu bakar'        => [540,  'KK'],
                'Bahan bakar minyak tanah'      => [40,   'KK'],
            ]],

            // Program KB & Pasangan Usia Subur
            ['kesehatan', 'kb', '', null, [
                'Pasangan usia subur'   => [1240, 'pasangan'],
                'Peserta KB aktif'      => [892,  'orang'],
                'KB MOW/MOP'            => [48,   'orang'],
                'KB IUD'                => [220,  'orang'],
                'KB Suntik'             => [380,  'orang'],
                'KB Pil'                => [190,  'orang'],
                'KB Kondom'             => [54,   'orang'],
            ]],

            // ── G. PERTANIAN & PETERNAKAN ────────────────────────────────────

            // Pengairan Sawah
            ['pertanian', 'pengairan', '', null, [
                'Sawah irigasi teknis'           => [45.5, 'Ha'],
                'Sawah irigasi setengah teknis'  => [22.0, 'Ha'],
                'Sawah tadah hujan'              => [12.5, 'Ha'],
            ]],

            // Luas Panen & Produksi
            ['pertanian', 'produksi', '', null, [
                'Padi — luas panen'       => [80,  'Ha'],
                'Padi — produksi'         => [480, 'ton'],
                'Jagung — luas panen'     => [12,  'Ha'],
                'Jagung — produksi'       => [72,  'ton'],
                'Ketela — luas panen'     => [8,   'Ha'],
                'Ketela — produksi'       => [160, 'ton'],
                'Sayuran — luas panen'    => [5,   'Ha'],
                'Buah-buahan — luas panen'=> [3,   'Ha'],
            ]],

            // Kelompok Tani
            ['pertanian', 'kelompok_tani', '', null, [
                'Jumlah kelompok tani'   => [8,   'kelompok'],
                'Jumlah anggota aktif'   => [342, 'orang'],
            ]],

            // Populasi Ternak Besar
            ['pertanian', 'ternak', 'jumlah', 'ekor', [
                'Sapi'   => 48,
                'Kerbau' => 12,
                'Kambing'=> 186,
                'Domba'  => 54,
                'Babi'   => 30,
            ]],

            // Populasi Unggas
            ['pertanian', 'unggas', 'jumlah', 'ekor', [
                'Ayam' => 2840,
                'Itik' => 420,
                'Puyuh'=> 180,
            ]],

            // ── H. EKONOMI ───────────────────────────────────────────────────

            // Industri Menengah/Besar per jenis
            ['ekonomi', 'industri_besar', 'jumlah', 'unit', [
                'Makanan & Minuman' => 2,
                'Tekstil'           => 0,
                'Kayu & Olahan'     => 1,
                'Kertas'            => 0,
                'Kimia'             => 0,
                'Logam'             => 1,
            ]],

            // Industri Kecil & Kerajinan Rumah Tangga
            ['ekonomi', 'industri_kecil', 'jumlah', 'unit', [
                'Kulit'            => 2,
                'Kayu'             => 8,
                'Anyaman'          => 15,
                'Kain/Tekstil'     => 6,
                'Makanan & Minuman'=> 24,
                'Lainnya'          => 10,
            ]],

            // Lembaga Keuangan
            ['ekonomi', 'keuangan', 'jumlah', 'unit', [
                'Bank Umum' => 1,
                'BPR'       => 0,
                'KUD'       => 1,
                'Koperasi'  => 3,
                'Pegadaian' => 0,
            ]],

            // Sarana Perdagangan
            ['ekonomi', 'perdagangan', 'jumlah', 'unit', [
                'Pasar Modern'           => 0,
                'Pasar Tradisional'      => 1,
                'Pasar Tanpa Bangunan'   => 2,
                'Toko/Warung'            => 86,
            ]],

            // Penerimaan PBB & Listrik
            ['ekonomi', 'pajak_listrik', '', null, [
                'Penerimaan PBB'           => [48500000, 'Rp'],
                'Rumah berlistrik PLN'     => [1620,     'unit'],
                'Rumah tanpa listrik'      => [300,      'unit'],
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

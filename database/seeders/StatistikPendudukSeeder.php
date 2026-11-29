<?php

namespace Database\Seeders;

use App\Models\Statistik;
use Illuminate\Database\Seeder;

/**
 * Data dummy statistik penduduk per kategori (jenis kelamin, rentang umur,
 * kategori umur, agama), termasuk warga yang "Belum Mengisi".
 * Setiap kategori dijumlahkan = Total Penduduk (6.842 jiwa).
 *
 * Aman dijalankan berulang: php artisan db:seed --class=StatistikPendudukSeeder
 */
class StatistikPendudukSeeder extends Seeder
{
    public const TAHUN = 2026;

    public function run(): void
    {
        $data = [
            // [kategori, kelompok, kolom, satuan, [label => nilai]]
            ['kependudukan', 'umum', '', null, [
                'Total Penduduk'  => [6842, 'jiwa'],
                'Kepala Keluarga' => [1920, 'KK'],
            ]],
            ['kependudukan', 'jenis_kelamin', 'jumlah', 'jiwa', [
                'Laki-laki'     => 3460,
                'Perempuan'     => 3310,
                'Belum Mengisi' => 72,
            ]],
            ['kependudukan', 'rentang_umur', 'jumlah', 'jiwa', [
                '0–9 tahun'     => 1050,
                '10–19 tahun'   => 1120,
                '20–29 tahun'   => 1080,
                '30–39 tahun'   => 1010,
                '40–49 tahun'   => 920,
                '50–59 tahun'   => 760,
                '60–69 tahun'   => 520,
                '70+ tahun'     => 300,
                'Belum Mengisi' => 82,
            ]],
            ['kependudukan', 'kategori_umur', 'jumlah', 'jiwa', [
                'Balita (0–5)'     => 560,
                'Anak-anak (6–11)' => 690,
                'Remaja (12–25)'   => 1620,
                'Dewasa (26–45)'   => 2050,
                'Lansia (46–65)'   => 1380,
                'Manula (65+)'     => 460,
                'Belum Mengisi'    => 82,
            ]],
            ['agama', 'agama', 'jumlah', 'jiwa', [
                'Islam'         => 4080,
                'Katolik'       => 1465,
                'Protestan'     => 1090,
                'Hindu'         => 88,
                'Buddha'        => 49,
                'Belum Mengisi' => 70,
            ]],
        ];

        // Versi lama menaruh Laki-laki/Perempuan di kelompok "umum" sehingga ikut
        // tercampur dengan Total Penduduk & Kepala Keluarga di grafik.
        Statistik::where('kategori', 'kependudukan')->where('kelompok', 'umum')
            ->whereIn('label', ['Laki-laki', 'Perempuan'])->delete();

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

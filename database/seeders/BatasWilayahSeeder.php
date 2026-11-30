<?php

namespace Database\Seeders;

use App\Models\BatasWilayah;
use Illuminate\Database\Seeder;

/**
 * Batas wilayah Desa Marga Mulya, Kec. Mauk, Kab. Tangerang, Banten.
 *
 * Sumber: posisi desa-desa di Kecamatan Mauk pada OpenStreetMap (Nominatim),
 * dihitung arah & jaraknya dari titik pusat Desa Marga Mulya. Belum ada dokumen
 * resmi desa yang ditemukan secara daring — mohon cocokkan dengan data Kantor Desa.
 *
 * Aman dijalankan berulang: php artisan db:seed --class=BatasWilayahSeeder
 */
class BatasWilayahSeeder extends Seeder
{
    public function run(): void
    {
        $batas = [
            'Utara'   => 'Desa Tanjung Kait',
            'Timur'   => 'Desa Tanjung Anom',
            'Selatan' => 'Desa Banyu Asih dan Desa Tegal Kunir Lor',
            'Barat'   => 'Desa Ketapang',
        ];

        foreach ($batas as $arah => $desa) {
            BatasWilayah::updateOrCreate(['arah' => $arah], ['berbatasan_dengan' => $desa]);
        }
    }
}

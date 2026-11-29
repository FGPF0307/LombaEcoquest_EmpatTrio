<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Organisasi;
use Illuminate\Database\Seeder;

/**
 * Data dummy organisasi desa & kegiatan rutin (agenda dengan is_rutin = true).
 * Aman dijalankan berulang: php artisan db:seed --class=OrganisasiSeeder
 */
class OrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $organisasi = [
            ['nama' => 'Badan Permusyawaratan Desa', 'singkatan' => 'BPD', 'jenis' => 'pemerintahan', 'ketua' => 'Yohanes Ahok', 'jumlah_anggota' => 7,
             'deskripsi' => 'Lembaga perwakilan warga yang membahas dan menyepakati peraturan desa bersama kepala desa.', 'kegiatan_rutin' => 'Rapat pleno setiap bulan'],
            ['nama' => 'Lembaga Pemberdayaan Masyarakat', 'singkatan' => 'LPM', 'jenis' => 'kemasyarakatan', 'ketua' => 'Suparman', 'jumlah_anggota' => 15,
             'deskripsi' => 'Mitra pemerintah desa dalam merencanakan dan mengawasi pembangunan.', 'kegiatan_rutin' => 'Musyawarah perencanaan tiap triwulan'],
            ['nama' => 'Pemberdayaan Kesejahteraan Keluarga', 'singkatan' => 'PKK', 'jenis' => 'perempuan', 'ketua' => 'Ny. Theresia Suhaimi', 'jumlah_anggota' => 45,
             'deskripsi' => 'Menggerakkan 10 program pokok PKK: kesehatan keluarga, pangan, pendidikan, dan ekonomi rumah tangga.', 'kegiatan_rutin' => 'Arisan & pertemuan rutin setiap Rabu minggu pertama'],
            ['nama' => 'Karang Taruna Bina Muda', 'singkatan' => 'Karang Taruna', 'jenis' => 'pemuda', 'ketua' => 'Rendi Saputra', 'jumlah_anggota' => 62,
             'deskripsi' => 'Wadah pemuda desa untuk kegiatan sosial, olahraga, dan kewirausahaan.', 'kegiatan_rutin' => 'Latihan futsal Sabtu sore, kerja bakti bulanan'],
            ['nama' => 'Kader Posyandu Melati', 'singkatan' => 'Posyandu', 'jenis' => 'kemasyarakatan', 'ketua' => 'Ny. Maria Lestari', 'jumlah_anggota' => 20,
             'deskripsi' => 'Kader kesehatan yang melayani penimbangan balita, imunisasi, dan pemeriksaan lansia.', 'kegiatan_rutin' => 'Posyandu setiap tanggal 10'],
            ['nama' => 'Gabungan Kelompok Tani Sumber Rejeki', 'singkatan' => 'Gapoktan', 'jenis' => 'ekonomi', 'ketua' => 'Ahmad Zaini', 'jumlah_anggota' => 286,
             'deskripsi' => 'Gabungan 9 kelompok tani untuk pengadaan pupuk, alsintan, dan pemasaran hasil panen.', 'kegiatan_rutin' => 'Pertemuan kelompok tani setiap Jumat pagi'],
            ['nama' => 'Majelis Taklim Al-Ikhlas', 'singkatan' => null, 'jenis' => 'keagamaan', 'ketua' => 'Hj. Siti Aminah', 'jumlah_anggota' => 80,
             'deskripsi' => 'Kelompok pengajian ibu-ibu Desa Marga Mulya.', 'kegiatan_rutin' => 'Pengajian setiap Kamis malam'],
            ['nama' => 'Perlindungan Masyarakat', 'singkatan' => 'Linmas', 'jenis' => 'keamanan', 'ketua' => 'Paulus Ladang', 'jumlah_anggota' => 24,
             'deskripsi' => 'Membantu menjaga ketertiban, keamanan lingkungan, dan penanggulangan bencana.', 'kegiatan_rutin' => 'Ronda malam bergilir'],
        ];
        foreach ($organisasi as $i => $o) {
            Organisasi::updateOrCreate(['nama' => $o['nama']], $o + ['urutan' => $i + 1]);
        }

        $rutin = [
            ['judul' => 'Posyandu Balita & Lansia',   'pola_rutin' => 'Setiap tanggal 10',          'waktu' => '08:00', 'lokasi' => 'Posyandu Melati',          'penyelenggara' => 'Kader Posyandu',  'deskripsi' => 'Penimbangan, imunisasi, dan pemeriksaan kesehatan balita serta lansia.'],
            ['judul' => 'Senam Lansia',               'pola_rutin' => 'Setiap Minggu',             'waktu' => '06:30', 'lokasi' => 'Lapangan Olahraga Desa',   'penyelenggara' => 'PKK',             'deskripsi' => 'Senam bersama untuk menjaga kebugaran warga lanjut usia.'],
            ['judul' => 'Kerja Bakti Lingkungan',     'pola_rutin' => 'Minggu terakhir tiap bulan', 'waktu' => '07:00', 'lokasi' => 'Seluruh dusun',            'penyelenggara' => 'Karang Taruna',   'deskripsi' => 'Gotong royong membersihkan saluran air dan jalan desa.'],
            ['judul' => 'Pengajian Majelis Taklim',   'pola_rutin' => 'Setiap Kamis malam',        'waktu' => '19:30', 'lokasi' => 'Masjid Al-Ikhlas',         'penyelenggara' => 'Majelis Taklim',  'deskripsi' => 'Kajian keagamaan rutin ibu-ibu desa.'],
            ['judul' => 'Pertemuan PKK',              'pola_rutin' => 'Rabu minggu pertama',       'waktu' => '14:00', 'lokasi' => 'Balai Desa Marga Mulya',   'penyelenggara' => 'PKK',             'deskripsi' => 'Arisan dan pembahasan program kerja PKK.'],
            ['judul' => 'Ronda Malam',                'pola_rutin' => 'Setiap malam (bergilir)',   'waktu' => '22:00', 'lokasi' => 'Pos ronda tiap RT',        'penyelenggara' => 'Linmas',          'deskripsi' => 'Siskamling bergilir antar warga untuk keamanan lingkungan.'],
        ];
        foreach ($rutin as $r) {
            Agenda::updateOrCreate(
                ['judul' => $r['judul'], 'is_rutin' => true],
                $r + ['is_rutin' => true, 'tanggal_mulai' => '2026-01-01']
            );
        }
    }
}

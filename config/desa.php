<?php
// config/desa.php – Konfigurasi tetap desa (bukan konten — tidak ada di DB)
// Dipakai: semua Controller publik & admin via config('desa.*')
return [

    'kategori_berita' => [
        'pembangunan' => 'Pembangunan',
        'kesehatan'   => 'Kesehatan',
        'pendidikan'  => 'Pendidikan',
        'ekonomi'     => 'Ekonomi',
        'sosial'      => 'Sosial',
        'pengumuman'  => 'Pengumuman',
    ],

    'kategori_galeri' => [
        'kegiatan'    => 'Kegiatan',
        'wisata'      => 'Wisata',
        'budaya'      => 'Budaya',
        'umkm'        => 'UMKM',
        'pembangunan' => 'Pembangunan',
        'alam'        => 'Alam',
    ],

    'kategori_umkm' => [
        'makanan'   => 'Makanan & Minuman',
        'kerajinan' => 'Kerajinan',
        'fashion'   => 'Fashion',
        'pertanian' => 'Pertanian',
        'jasa'      => 'Jasa',
    ],

    'kategori_fasilitas' => [
        'pemerintahan' => 'Pemerintahan',
        'keamanan'     => 'Keamanan',
        'kesehatan'    => 'Kesehatan',
        'ibadah'       => 'Ibadah',
        'umum'         => 'Umum',
    ],

    'kategori_pengaduan' => [
        'infrastruktur' => 'Infrastruktur',
        'administrasi'  => 'Administrasi',
        'lingkungan'    => 'Lingkungan',
        'keamanan'      => 'Keamanan',
        'sosial'        => 'Sosial',
        'lainnya'       => 'Lainnya',
    ],

    'status_pengaduan' => [
        'diterima' => 'Diterima',
        'diproses' => 'Diproses',
        'selesai'  => 'Selesai',
        'ditolak'  => 'Ditolak',
    ],

    'infografis_tabs' => [
        'penduduk'      => 'Kependudukan',
        'pendidikan'    => 'Pendidikan',
        'kesehatan'     => 'Kesehatan',
        'pertanian'     => 'Pertanian',
        'ekonomi'       => 'Ekonomi',
        'infrastruktur' => 'Infrastruktur',
    ],
];

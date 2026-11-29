<?php

/*
|--------------------------------------------------------------------------
| Daftar kategori data statistik desa
|--------------------------------------------------------------------------
| Dipakai bersama oleh halaman Infografis (publik) dan menu Statistik Data
| Desa (admin). Data disimpan di tabel `statistik`:
|   kategori + kelompok  → kunci grup di bawah ("kategori|kelompok")
|   label                → baris (mis. "Laki-laki", "SD/MI")
|   kolom                → kolom untuk tipe "matriks" (mis. "negeri", "guru")
|
| Tipe tampilan:
|   ringkasan → kotak angka di atas (tanpa grafik)
|   grafik    → grafik pie/bar + tabel jumlah & persen
|   tabel     → tabel jumlah saja (tanpa grafik & tanpa persen)
|   matriks   → tabel banyak kolom + grafik batang untuk kolom di 'grafik_kolom'
*/

return [

    // Tab di halaman Infografis (urutan = urutan tab). APBDes & Proyek ditambahkan terpisah di view.
    'tab' => [
        'kependudukan'  => ['judul' => 'Kependudukan',          'label' => 'Statistik Desa',      'h2' => 'Data Kependudukan',           'icon' => 'users'],
        'wilayah'       => ['judul' => 'Wilayah',               'label' => 'Geografis',           'h2' => 'Data Wilayah',                'icon' => 'map'],
        'kesehatan'     => ['judul' => 'Kesehatan',             'label' => 'Kesehatan Masyarakat','h2' => 'Data Kesehatan',              'icon' => 'heart'],
        'pertanian'     => ['judul' => 'Pertanian & Peternakan','label' => 'Sektor Pertanian',    'h2' => 'Pertanian & Peternakan',      'icon' => 'sprout'],
        'ekonomi'       => ['judul' => 'Ekonomi',               'label' => 'Perekonomian Desa',   'h2' => 'Data Ekonomi',                'icon' => 'briefcase'],
        'infrastruktur' => ['judul' => 'Infrastruktur',         'label' => 'Sarana Prasarana',    'h2' => 'Data Infrastruktur',          'icon' => 'road'],
    ],

    'grup' => [
        // ===== KEPENDUDUKAN =====
        'kependudukan|umum'          => ['tab' => 'kependudukan', 'tipe' => 'ringkasan', 'judul' => 'Ringkasan Kependudukan',     'satuan' => 'jiwa'],
        'kependudukan|jenis_kelamin' => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Perbandingan Jenis Kelamin', 'header' => 'JENIS KELAMIN', 'satuan' => 'jiwa', 'cek_total' => true],
        'kependudukan|rentang_umur'  => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Rentang Umur',               'header' => 'RENTANG UMUR',  'satuan' => 'jiwa', 'cek_total' => true],
        'kependudukan|kategori_umur' => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Kategori Umur',              'header' => 'KATEGORI UMUR', 'satuan' => 'jiwa', 'cek_total' => true],
        'kependudukan|perkawinan'    => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Pernikahan & Perceraian',    'header' => 'PERISTIWA',     'satuan' => 'peristiwa', 'awal' => 'bar',
                                         'ket' => 'Jumlah peristiwa pernikahan dan perceraian yang tercatat dalam satu tahun.'],
        'pendidikan|pendidikan'      => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Tingkat Pendidikan',         'header' => 'PENDIDIKAN',    'satuan' => 'jiwa', 'cek_total' => true],
        'sarana_pendidikan|sekolah'  => ['tab' => 'kependudukan', 'tipe' => 'matriks', 'judul' => 'Sarana Pendidikan Formal',  'header' => 'JENJANG',
                                         'kolom' => ['negeri' => 'Sekolah Negeri', 'swasta' => 'Sekolah Swasta', 'ruang_kelas' => 'Ruang Kelas', 'guru' => 'Guru', 'murid' => 'Murid'],
                                         'grafik_kolom' => ['negeri', 'swasta'], 'judul_grafik' => 'Jumlah sekolah per jenjang'],
        'sarana_pendidikan|nonformal'   => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Lembaga Pendidikan Non-Formal', 'header' => 'JENIS KURSUS',  'satuan' => 'lembaga', 'awal' => 'bar'],
        'sarana_pendidikan|luar_sekolah' => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Pendidikan Luar Sekolah (Kejar Paket)', 'header' => 'PROGRAM', 'satuan' => 'peserta'],
        'pekerjaan|pekerjaan'        => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Mata Pencaharian',           'header' => 'PEKERJAAN',     'satuan' => 'jiwa'],
        'agama|agama'                => ['tab' => 'kependudukan', 'tipe' => 'grafik', 'judul' => 'Agama',                      'header' => 'AGAMA',         'satuan' => 'jiwa', 'cek_total' => true, 'lampiran' => 'agama|tempat_ibadah'],
        'agama|tempat_ibadah'        => ['tab' => 'kependudukan', 'tipe' => 'tabel',  'judul' => 'Fasilitas Ibadah',           'header' => 'TEMPAT IBADAH', 'satuan' => 'unit', 'sub' => true],
        'agama|nama_ibadah'          => ['tab' => 'kependudukan', 'tipe' => 'tabel',  'judul' => 'Daftar Nama Tempat Ibadah',  'header' => 'NAMA TEMPAT IBADAH', 'satuan' => '', 'sub' => true,
                                         'ket' => 'Label = nama tempat ibadah, Satuan = jenis (Masjid / Mushola / Gereja / dll).'],

        // ===== WILAYAH =====
        'wilayah|umum'               => ['tab' => 'wilayah', 'tipe' => 'tabel', 'judul' => 'Data Wilayah', 'header' => 'KELOMPOK', 'satuan' => '', 'desimal' => 2],

        // ===== KESEHATAN =====
        'kesehatan|fasilitas'        => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Fasilitas Kesehatan',          'header' => 'FASILITAS',    'satuan' => 'unit', 'awal' => 'bar'],
        'kesehatan|tenaga'           => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Tenaga Kesehatan',             'header' => 'TENAGA',       'satuan' => 'orang', 'awal' => 'bar'],
        'kesehatan|imunisasi'        => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Imunisasi Bayi',               'header' => 'JENIS IMUNISASI', 'satuan' => 'bayi', 'awal' => 'bar', 'tanpa_persen' => true,
                                         'ket' => 'Jumlah bayi yang telah menerima tiap jenis imunisasi.'],
        'kesehatan|gizi_balita'      => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Status Gizi Balita',           'header' => 'STATUS GIZI',  'satuan' => 'balita'],
        'kesehatan|air_bersih'       => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Sumber Air Bersih',            'header' => 'SUMBER AIR',   'satuan' => 'KK'],
        'kesehatan|jenis_rumah'      => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Jenis Rumah',                  'header' => 'JENIS RUMAH',  'satuan' => 'unit'],
        'kesehatan|jamban'           => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Jenis Jamban',                 'header' => 'JENIS JAMBAN', 'satuan' => 'KK'],
        'kesehatan|bahan_bakar'      => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Bahan Bakar Rumah Tangga',     'header' => 'BAHAN BAKAR',  'satuan' => 'KK'],
        'kesehatan|kb'               => ['tab' => 'kesehatan', 'tipe' => 'grafik', 'judul' => 'Peserta KB per Metode',        'header' => 'METODE KB',    'satuan' => 'akseptor'],
        'kesehatan|pus'              => ['tab' => 'kesehatan', 'tipe' => 'tabel',  'judul' => 'Pasangan Usia Subur (PUS)',    'header' => 'KETERANGAN',   'satuan' => 'pasangan'],

        // ===== PERTANIAN & PETERNAKAN =====
        'pertanian|pengairan_sawah'  => ['tab' => 'pertanian', 'tipe' => 'grafik', 'judul' => 'Luas Sawah menurut Jenis Pengairan', 'header' => 'JENIS PENGAIRAN', 'satuan' => 'Ha', 'desimal' => 1],
        'pertanian|panen'            => ['tab' => 'pertanian', 'tipe' => 'matriks', 'judul' => 'Luas Panen & Produksi',  'header' => 'KOMODITAS',
                                         'kolom' => ['luas_panen' => 'Luas Panen (Ha)', 'produksi' => 'Produksi (Ton)'],
                                         'grafik_kolom' => ['produksi'], 'judul_grafik' => 'Produksi per komoditas (ton)', 'desimal' => 1],
        'pertanian|kelompok_tani'    => ['tab' => 'pertanian', 'tipe' => 'tabel',  'judul' => 'Kelompok Tani',           'header' => 'KETERANGAN', 'satuan' => ''],
        'pertanian|ternak'           => ['tab' => 'pertanian', 'tipe' => 'grafik', 'judul' => 'Populasi Ternak Besar & Kecil', 'header' => 'JENIS TERNAK', 'satuan' => 'ekor', 'awal' => 'bar'],
        'pertanian|unggas'           => ['tab' => 'pertanian', 'tipe' => 'grafik', 'judul' => 'Populasi Unggas',         'header' => 'JENIS UNGGAS', 'satuan' => 'ekor', 'awal' => 'bar'],

        // ===== EKONOMI =====
        'ekonomi|industri_besar'     => ['tab' => 'ekonomi', 'tipe' => 'grafik', 'judul' => 'Industri Menengah & Besar',       'header' => 'JENIS INDUSTRI', 'satuan' => 'unit usaha', 'awal' => 'bar'],
        'ekonomi|industri_kecil'     => ['tab' => 'ekonomi', 'tipe' => 'grafik', 'judul' => 'Industri Kecil & Kerajinan Rumah Tangga', 'header' => 'JENIS KERAJINAN', 'satuan' => 'unit usaha', 'awal' => 'bar'],
        'ekonomi|lembaga_keuangan'   => ['tab' => 'ekonomi', 'tipe' => 'grafik', 'judul' => 'Lembaga Keuangan',               'header' => 'LEMBAGA',     'satuan' => 'unit', 'awal' => 'bar'],
        'ekonomi|perdagangan'        => ['tab' => 'ekonomi', 'tipe' => 'grafik', 'judul' => 'Sarana Perdagangan',             'header' => 'SARANA',      'satuan' => 'unit', 'awal' => 'bar'],

        // ===== INFRASTRUKTUR =====
        'infrastruktur|jalan'        => ['tab' => 'infrastruktur', 'tipe' => 'matriks', 'judul' => 'Panjang & Kondisi Jalan', 'header' => 'STATUS JALAN',
                                         'kolom' => ['panjang' => 'Panjang (km)', 'baik' => 'Kondisi Baik (km)', 'rusak' => 'Kondisi Rusak (km)'],
                                         'grafik_kolom' => ['baik', 'rusak'], 'judul_grafik' => 'Kondisi jalan per status (km)', 'desimal' => 1],
        'infrastruktur|permukaan_jalan' => ['tab' => 'infrastruktur', 'tipe' => 'grafik', 'judul' => 'Jenis Permukaan Jalan', 'header' => 'PERMUKAAN', 'satuan' => 'km', 'desimal' => 1],
    ],
];

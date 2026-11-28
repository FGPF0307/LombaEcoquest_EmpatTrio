<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PengaturanDesa;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Agenda;
use App\Models\Dokumen;
use App\Models\Fasilitas;
use App\Models\Layanan;
use App\Models\Aparat;
use App\Models\Statistik;
use App\Models\Apbdes;
use App\Models\ApbdesRincian;
use App\Models\Proyek;
use App\Models\Umkm;
use App\Models\Potensi;
use App\Models\KontakPenting;
use App\Models\RtRw;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Desa',
            'email'    => 'admin@desa.id',
            'password' => Hash::make('password123'),
        ]);

        PengaturanDesa::create([
            'nama_desa'         => 'Marga Mulya',
            'kecamatan'         => 'Toho',
            'kabupaten'         => 'Mempawah',
            'provinsi'          => 'Kalimantan Barat',
            'telepon'           => '(0561) 123-456',
            'email'             => 'info@margamulya.desa.id',
            'tagline'           => 'Maju Bersama Marga Mulya',
            'visi'              => 'Terwujudnya Desa Marga Mulya yang mandiri, sejahtera, dan berbudaya melalui tata kelola pemerintahan yang baik.',
            'misi'              => "1. Meningkatkan kualitas pelayanan publik yang transparan dan akuntabel\n2. Mengembangkan potensi ekonomi lokal berbasis sumber daya desa\n3. Memperkuat gotong royong dan kebersamaan masyarakat\n4. Menjaga kelestarian lingkungan dan budaya lokal",
            'sejarah'           => 'Desa Marga Mulya berdiri sejak tahun 1952 ketika para perintis dari berbagai daerah membuka lahan di wilayah Kecamatan Toho. Nama "Marga Mulya" berarti jalan menuju kemuliaan, mencerminkan harapan para pendiri agar desa ini terus berkembang dan memberikan kehidupan yang layak bagi seluruh warganya. Seiring waktu, desa ini berkembang menjadi salah satu desa yang dikenal dengan hasil pertanian dan kekayaan budayanya di Kabupaten Mempawah.',
            'luas_wilayah'      => 184.5,
            'nama_kades'        => 'Paulus Suhaimi',
            'sambutan_kades'    => 'Assalamualaikum warahmatullahi wabarakatuh, salam sejahtera bagi kita semua. Puji syukur ke hadirat Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya kepada kita. Selamat datang di website resmi Desa Marga Mulya. Melalui website ini, kami berupaya memberikan informasi yang transparan dan akuntabel kepada seluruh warga dan masyarakat luas tentang perkembangan pembangunan, pelayanan, serta potensi desa kita tercinta. Kami mengundang seluruh warga untuk bersama-sama membangun Desa Marga Mulya yang lebih maju, mandiri, dan sejahtera. Aspirasi dan partisipasi aktif Anda sangat kami harapkan.',
            'deskripsi_singkat' => 'Desa Marga Mulya adalah desa yang subur di Kecamatan Toho, Kabupaten Mempawah, Kalimantan Barat, dikenal dengan hasil pertanian dan kekayaan budaya lokal.',
        ]);

        Banner::insert([
            ['judul' => 'Selamat Datang di Desa Marga Mulya', 'subjudul' => 'Maju Bersama Marga Mulya',         'path_gambar' => 'banner/placeholder.jpg', 'urutan' => 1, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Program Desa Digital 2026',           'subjudul' => 'Layanan lebih mudah dan transparan', 'path_gambar' => 'banner/placeholder.jpg', 'urutan' => 2, 'is_aktif' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Berita::insert([
            ['judul' => 'Gotong Royong Perbaikan Saluran Irigasi Dusun II', 'slug' => 'gotong-royong-irigasi-dusun-ii',    'isi' => 'Ratusan warga bersama perangkat desa memperbaiki saluran irigasi sepanjang 600 meter demi kelancaran musim tanam mendatang.', 'ringkasan' => 'Ratusan warga perbaiki irigasi 600m bersama perangkat desa.', 'kategori' => 'pembangunan', 'status' => 'terbit', 'is_featured' => true,  'published_at' => now()->subDays(2), 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Posyandu Balita Capai Cakupan Imunisasi 96 Persen',  'slug' => 'posyandu-imunisasi-96-persen',      'isi' => 'Kader posyandu bersama bidan desa berhasil menjaga cakupan imunisasi dasar lengkap bagi balita di atas 96 persen.', 'ringkasan' => 'Cakupan imunisasi balita capai 96 persen.', 'kategori' => 'kesehatan', 'status' => 'terbit', 'is_featured' => false, 'published_at' => now()->subDays(5), 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Panen Raya Padi: Produksi Naik 8 Persen',           'slug' => 'panen-raya-produksi-naik',          'isi' => 'Gabungan kelompok tani melaporkan kenaikan produksi padi 8 persen berkat penggunaan benih unggul dan irigasi lancar.', 'ringkasan' => 'Produksi padi naik 8 persen musim ini.', 'kategori' => 'pertanian', 'status' => 'terbit', 'is_featured' => false, 'published_at' => now()->subDays(8), 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Festival Sedekah Bumi Meriahkan Akhir Tahun',       'slug' => 'festival-sedekah-bumi',             'isi' => 'Pawai hasil bumi, pentas seni rebana, dan pencak silat menjadi daya tarik tahunan warga Marga Mulya.', 'ringkasan' => 'Festival tahunan sedekah bumi digelar meriah.', 'kategori' => 'budaya', 'status' => 'terbit', 'is_featured' => false, 'published_at' => now()->subDays(12), 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Pelunasan PBB 2026 Diperpanjang hingga 15 Desember', 'slug' => 'perpanjangan-pbb-2026',            'isi' => 'Warga dapat membayar melalui petugas dusun atau kantor desa pada jam layanan yang berlaku.', 'ringkasan' => 'Pelunasan PBB 2026 diperpanjang.', 'kategori' => 'pengumuman', 'status' => 'terbit', 'is_featured' => false, 'published_at' => now()->subDays(1), 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Jadwal Pembagian Bantuan Pangan Tahap IV',           'slug' => 'bantuan-pangan-tahap-iv',           'isi' => 'Pengambilan di balai desa dengan membawa KTP dan kartu keluarga. Hadir sesuai jadwal yang ditetapkan.', 'ringkasan' => 'Bantuan pangan tahap IV segera dibagikan.', 'kategori' => 'pengumuman', 'status' => 'terbit', 'is_featured' => false, 'published_at' => now()->subDays(3), 'created_at' => now(), 'updated_at' => now()],
        ]);

        Agenda::insert([
            ['judul' => 'Posyandu Balita & Lansia',                      'tanggal_mulai' => '2026-11-27', 'waktu' => '08:00', 'lokasi' => 'Balai Desa Marga Mulya',  'deskripsi' => 'Pelayanan kesehatan rutin posyandu balita dan lansia.',          'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Musyawarah Desa Perencanaan Pembangunan',        'tanggal_mulai' => '2026-12-03', 'waktu' => '09:00', 'lokasi' => 'Aula Kantor Desa',        'deskripsi' => 'Musyawarah perencanaan pembangunan desa tahun 2027.',           'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Pelatihan Kemasan Produk UMKM',                  'tanggal_mulai' => '2026-12-10', 'waktu' => '08:00', 'lokasi' => 'Balai Desa',              'deskripsi' => 'Pelatihan kemasan dan pemasaran digital untuk pelaku UMKM.',     'created_at' => now(), 'updated_at' => now()],
        ]);

        Dokumen::insert([
            ['judul' => 'APBDes 2026',                       'kategori' => 'laporan',   'tahun' => 2026, 'path_file' => 'dokumen/apbdes-2026.pdf',   'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Peraturan Desa No. 1 Tahun 2026',  'kategori' => 'peraturan', 'tahun' => 2026, 'path_file' => 'dokumen/perdes-01-2026.pdf', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Fasilitas::insert([
            ['nama' => 'SD Negeri Marga Mulya 01',   'kategori' => 'pendidikan', 'jenis' => 'SD Negeri',    'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'SD Negeri Marga Mulya 02',   'kategori' => 'pendidikan', 'jenis' => 'SD Negeri',    'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'SMP Negeri 1 Toho',          'kategori' => 'pendidikan', 'jenis' => 'SMP Negeri',   'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Puskesmas Pembantu Toho',    'kategori' => 'kesehatan',  'jenis' => 'Puskesmas',    'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Posyandu Melati',             'kategori' => 'kesehatan',  'jenis' => 'Posyandu',     'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Masjid Al-Ikhlas',            'kategori' => 'ibadah',     'jenis' => 'Masjid',       'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Gereja Kristen Protestan',    'kategori' => 'ibadah',     'jenis' => 'Gereja',       'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Lapangan Olahraga Desa',      'kategori' => 'umum',       'jenis' => 'Lapangan',     'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Balai Desa Marga Mulya',      'kategori' => 'umum',       'jenis' => 'Balai Desa',   'jumlah' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Layanan::insert([
            ['nama' => 'Surat Keterangan Domisili',   'slug' => 'surat-keterangan-domisili',   'deskripsi' => 'Surat keterangan tempat tinggal resmi.',          'syarat' => "KTP asli\nKartu Keluarga",              'estimasi_waktu' => '1 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Keterangan Usaha',      'slug' => 'surat-keterangan-usaha',      'deskripsi' => 'SKU untuk pelaku usaha kecil dan menengah.',      'syarat' => "KTP asli\nFoto lokasi usaha",           'estimasi_waktu' => '2 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Pengantar KTP / KK',    'slug' => 'surat-pengantar-ktp-kk',      'deskripsi' => 'Surat pengantar untuk pengurusan KTP dan KK.',    'syarat' => "Dokumen pendukung\nSurat pengantar RT",  'estimasi_waktu' => '1 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Keterangan Tidak Mampu','slug' => 'surat-keterangan-tidak-mampu','deskripsi' => 'SKTM untuk keperluan sosial dan pendidikan.',     'syarat' => "KTP & KK\nSurat pengantar RT/RW",       'estimasi_waktu' => '1–2 hari kerja', 'biaya' => null, 'is_aktif' => true, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Izin Keramaian',               'slug' => 'izin-keramaian',               'deskripsi' => 'Izin penyelenggaraan kegiatan masyarakat.',       'syarat' => "Proposal kegiatan\nKTP penanggung jawab",'estimasi_waktu' => '2–3 hari kerja', 'biaya' => null, 'is_aktif' => true, 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Keterangan Kelahiran',   'slug' => 'surat-keterangan-kelahiran',   'deskripsi' => 'Surat pengantar laporan kelahiran ke Disdukcapil.','syarat' => "KTP orang tua\nKartu Keluarga",          'estimasi_waktu' => '1 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Keterangan Kematian',    'slug' => 'surat-keterangan-kematian',    'deskripsi' => 'Surat keterangan untuk pengurusan akta kematian.', 'syarat' => "KTP almarhum\nKartu Keluarga",           'estimasi_waktu' => '1 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Surat Keterangan Pindah',      'slug' => 'surat-keterangan-pindah',      'deskripsi' => 'Surat pengantar pindah domisili antar desa/kota.', 'syarat' => "KTP & KK\nSurat pengantar RT/RW",        'estimasi_waktu' => '2 hari kerja',   'biaya' => null, 'is_aktif' => true, 'urutan' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Aparat::insert([
            ['nama' => 'Paulus Suhaimi',  'jabatan' => 'Kepala Desa',       'urutan' => 1, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Yusuf Hartono',   'jabatan' => 'Sekretaris Desa',   'urutan' => 2, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Maria Lestari',   'jabatan' => 'Kaur Keuangan',     'urutan' => 3, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Ahmad Zaini',     'jabatan' => 'Kaur Perencanaan',  'urutan' => 4, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sinta Wulandari', 'jabatan' => 'Kasi Pemerintahan', 'urutan' => 5, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rudi Pranoto',    'jabatan' => 'Kepala Dusun I',    'urutan' => 6, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Dian Permata',    'jabatan' => 'Kepala Dusun II',   'urutan' => 7, 'foto' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Statistik — data kependudukan dan wilayah
        Statistik::insert([
            // Kependudukan — label harus match query BerandaController
            ['kategori' => 'kependudukan', 'kelompok' => 'umum',    'label' => 'Total Penduduk',    'kolom' => '',       'nilai' => 6842,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'kependudukan', 'kelompok' => 'umum',    'label' => 'Kepala Keluarga',   'kolom' => '',       'nilai' => 1920,  'satuan' => 'KK',    'tahun' => 2026, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'kependudukan', 'kelompok' => 'umum',    'label' => 'Laki-laki',         'kolom' => '',       'nilai' => 3498,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'kependudukan', 'kelompok' => 'umum',    'label' => 'Perempuan',         'kolom' => '',       'nilai' => 3344,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            // Wilayah (Poin B)
            ['kategori' => 'wilayah',      'kelompok' => 'umum',    'label' => 'Luas Wilayah',      'kolom' => '',       'nilai' => 184.5, 'satuan' => 'Ha',    'tahun' => 2026, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'wilayah',      'kelompok' => 'umum',    'label' => 'Jumlah Dusun',      'kolom' => '',       'nilai' => 4,     'satuan' => 'Dusun', 'tahun' => 2026, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'wilayah',      'kelompok' => 'umum',    'label' => 'Jumlah RT',         'kolom' => '',       'nilai' => 18,    'satuan' => 'RT',    'tahun' => 2026, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'wilayah',      'kelompok' => 'umum',    'label' => 'Jumlah RW',         'kolom' => '',       'nilai' => 6,     'satuan' => 'RW',    'tahun' => 2026, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            // Agama (Poin D) — ditampilkan tabel netral, bukan grafis
            ['kategori' => 'agama',        'kelompok' => 'agama',   'label' => 'Islam',             'kolom' => 'jumlah', 'nilai' => 4120,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'agama',        'kelompok' => 'agama',   'label' => 'Katolik',           'kolom' => 'jumlah', 'nilai' => 1480,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'agama',        'kelompok' => 'agama',   'label' => 'Protestan',         'kolom' => 'jumlah', 'nilai' => 1102,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'agama',        'kelompok' => 'agama',   'label' => 'Hindu',             'kolom' => 'jumlah', 'nilai' => 90,    'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'agama',        'kelompok' => 'agama',   'label' => 'Buddha',            'kolom' => 'jumlah', 'nilai' => 50,    'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            // Pendidikan (Poin E)
            ['kategori' => 'pendidikan',   'kelompok' => 'pendidikan','label' => 'Tidak/Belum Sekolah','kolom' => 'jumlah','nilai' => 620,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pendidikan',   'kelompok' => 'pendidikan','label' => 'SD/Sederajat',     'kolom' => 'jumlah', 'nilai' => 2140, 'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pendidikan',   'kelompok' => 'pendidikan','label' => 'SMP/Sederajat',    'kolom' => 'jumlah', 'nilai' => 1820, 'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pendidikan',   'kelompok' => 'pendidikan','label' => 'SMA/Sederajat',    'kolom' => 'jumlah', 'nilai' => 1580, 'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pendidikan',   'kelompok' => 'pendidikan','label' => 'Diploma/S1+',      'kolom' => 'jumlah', 'nilai' => 682,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            // Pekerjaan (Poin F)
            ['kategori' => 'pekerjaan',    'kelompok' => 'pekerjaan','label' => 'Petani',            'kolom' => 'jumlah', 'nilai' => 1840, 'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pekerjaan',    'kelompok' => 'pekerjaan','label' => 'Buruh/Karyawan',    'kolom' => 'jumlah', 'nilai' => 980,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pekerjaan',    'kelompok' => 'pekerjaan','label' => 'Pedagang/Wirausaha','kolom' => 'jumlah', 'nilai' => 620,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pekerjaan',    'kelompok' => 'pekerjaan','label' => 'PNS/TNI/Polri',     'kolom' => 'jumlah', 'nilai' => 142,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['kategori' => 'pekerjaan',    'kelompok' => 'pekerjaan','label' => 'Lainnya',           'kolom' => 'jumlah', 'nilai' => 460,  'satuan' => 'jiwa',  'tahun' => 2026, 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $apbdes = Apbdes::create(['tahun' => 2026, 'keterangan' => 'APBDes Desa Marga Mulya Tahun Anggaran 2026']);

        ApbdesRincian::insert([
            ['apbdes_id' => $apbdes->id, 'jenis' => 'pendapatan', 'uraian' => 'Dana Desa',              'anggaran' => 920000000, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'pendapatan', 'uraian' => 'Alokasi Dana Desa',      'anggaran' => 420000000, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'pendapatan', 'uraian' => 'PADes',                  'anggaran' => 85000000,  'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'belanja',    'uraian' => 'Bidang Pembangunan',     'anggaran' => 650000000, 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'belanja',    'uraian' => 'Bidang Pemberdayaan',    'anggaran' => 280000000, 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'belanja',    'uraian' => 'Bidang Penyelenggaraan', 'anggaran' => 320000000, 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'jenis' => 'belanja',    'uraian' => 'Bidang Pembinaan',       'anggaran' => 175000000, 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Proyek::insert([
            ['apbdes_id' => $apbdes->id, 'nama' => 'Pembangunan Jalan Dusun II',      'slug' => 'pembangunan-jalan-dusun-ii',      'bidang' => 'pembangunan', 'deskripsi' => 'Pengaspalan jalan lingkungan sepanjang 500m demi kelancaran mobilitas warga.', 'anggaran' => 180000000, 'status' => 'berjalan', 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'nama' => 'Renovasi Balai Desa',             'slug' => 'renovasi-balai-desa',             'bidang' => 'pembangunan', 'deskripsi' => 'Perbaikan atap, dinding, dan pengecatan balai desa Marga Mulya.',              'anggaran' => 95000000,  'status' => 'selesai',  'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'nama' => 'Pembangunan Saluran Irigasi',     'slug' => 'pembangunan-saluran-irigasi',     'bidang' => 'pembangunan', 'deskripsi' => 'Perbaikan dan perluasan saluran irigasi untuk 80 ha lahan pertanian.',          'anggaran' => 220000000, 'status' => 'berjalan', 'created_at' => now(), 'updated_at' => now()],
            ['apbdes_id' => $apbdes->id, 'nama' => 'Pelatihan UMKM Digital',          'slug' => 'pelatihan-umkm-digital',          'bidang' => 'pemberdayaan','deskripsi' => 'Pelatihan pemasaran online dan kemasan produk untuk 40 pelaku UMKM.',          'anggaran' => 45000000,  'status' => 'selesai',  'created_at' => now(), 'updated_at' => now()],
        ]);

        Umkm::insert([
            ['nama_usaha' => 'Keripik Singkong Bu Sari',  'slug' => 'keripik-singkong-bu-sari',  'pemilik' => 'Sari Dewi',     'kategori' => 'makanan',   'no_wa' => '081234567890', 'deskripsi' => 'Keripik singkong renyah aneka rasa khas Marga Mulya.', 'created_at' => now(), 'updated_at' => now()],
            ['nama_usaha' => 'Anyaman Rotan Pak Hendra',  'slug' => 'anyaman-rotan-pak-hendra',  'pemilik' => 'Hendra Budi',   'kategori' => 'kerajinan', 'no_wa' => '082345678901', 'deskripsi' => 'Anyaman rotan berkualitas untuk perabot dan dekorasi.',   'created_at' => now(), 'updated_at' => now()],
            ['nama_usaha' => 'Gula Aren Alami Bu Rina',   'slug' => 'gula-aren-alami-bu-rina',   'pemilik' => 'Rina Susanti',  'kategori' => 'makanan',   'no_wa' => '083456789012', 'deskripsi' => 'Gula aren organik murni dari pohon aren lokal desa.',      'created_at' => now(), 'updated_at' => now()],
            ['nama_usaha' => 'Batik Dayak Marga Mulya',   'slug' => 'batik-dayak-marga-mulya',   'pemilik' => 'Yunita Sari',   'kategori' => 'kerajinan', 'no_wa' => '084567890123', 'deskripsi' => 'Batik motif Dayak Kalimantan khas Marga Mulya.',           'created_at' => now(), 'updated_at' => now()],
            ['nama_usaha' => 'Warung Makan Pak Yanto',    'slug' => 'warung-makan-pak-yanto',    'pemilik' => 'Yanto Prabowo', 'kategori' => 'kuliner',   'no_wa' => '085678901234', 'deskripsi' => 'Masakan khas Kalimantan dengan bahan-bahan segar lokal.',   'created_at' => now(), 'updated_at' => now()],
        ]);

        Potensi::insert([
            ['tipe' => 'wisata', 'nama' => 'Air Terjun Riam Mekar',       'slug' => 'air-terjun-riam-mekar',       'is_featured' => true,  'ringkasan' => 'Air terjun alami bertingkat di hutan desa.',           'deskripsi' => 'Air terjun alami bertingkat dua di kawasan hutan desa, dikelilingi vegetasi hijau dan udara segar khas Kalimantan Barat.',   'created_at' => now(), 'updated_at' => now()],
            ['tipe' => 'wisata', 'nama' => 'Agrowisata Padi Organik',     'slug' => 'agrowisata-padi-organik',     'is_featured' => true,  'ringkasan' => 'Hamparan sawah organik 80 Ha yang memukau.',            'deskripsi' => 'Lahan sawah organik seluas 80 hektare dengan pemandangan hijau membentang. Wisatawan dapat belajar bertani cara tradisional.',  'created_at' => now(), 'updated_at' => now()],
            ['tipe' => 'wisata', 'nama' => 'Kebun Aren Tradisional',      'slug' => 'kebun-aren-tradisional',      'is_featured' => true,  'ringkasan' => 'Kebun aren penghasil gula aren organik terbaik.',       'deskripsi' => 'Kebun pohon aren yang dikelola secara turun-temurun sebagai sumber gula aren organik unggulan Marga Mulya.',                   'created_at' => now(), 'updated_at' => now()],
            ['tipe' => 'budaya', 'nama' => 'Tarian Tradisional Dayak',    'slug' => 'tarian-tradisional-dayak',    'is_featured' => true,  'ringkasan' => 'Warisan tari adat Dayak yang masih dilestarikan.',     'deskripsi' => 'Tarian adat Dayak yang dipertunjukkan pada upacara adat, festival budaya, dan penyambutan tamu penting di desa.',                'created_at' => now(), 'updated_at' => now()],
            ['tipe' => 'budaya', 'nama' => 'Festival Sedekah Bumi',       'slug' => 'festival-sedekah-bumi',       'is_featured' => false, 'ringkasan' => 'Festival tahunan rasa syukur hasil bumi desa.',         'deskripsi' => 'Festival tahunan sebagai wujud rasa syukur atas hasil bumi, menampilkan pawai, pentas seni, dan bazar UMKM lokal.',              'created_at' => now(), 'updated_at' => now()],
            ['tipe' => 'budaya', 'nama' => 'Kerajinan Anyaman Rotan',     'slug' => 'kerajinan-anyaman-rotan',     'is_featured' => false, 'ringkasan' => 'Anyaman rotan berkualitas karya pengrajin desa.',       'deskripsi' => 'Kerajinan anyaman rotan yang diwariskan turun-temurun, menghasilkan produk perabot dan dekorasi rumah berkualitas tinggi.',      'created_at' => now(), 'updated_at' => now()],
        ]);

        // RT/RW — 6 RW, 18 RT total (3 RT per RW)
        $rtrwData = [];
        $ketuaRT = ['Sutrisno', 'Bambang W.', 'Heru S.', 'Dedy K.', 'Roni P.', 'Anto M.',
                    'Slamet R.', 'Wahyu T.', 'Gunawan', 'Poniran', 'Kasdi', 'Suwarno',
                    'Sarjono', 'Marsito', 'Sumardi', 'Karno', 'Suwito', 'Basuki'];
        $i = 0;
        $dusuns = ['Dusun I', 'Dusun I', 'Dusun II', 'Dusun II', 'Dusun III', 'Dusun IV'];
        foreach (range(1, 6) as $rw) {
            foreach (range(1, 3) as $rt) {
                $rtrwData[] = [
                    'rw'          => $rw,
                    'rt'          => $rt,
                    'dusun'       => $dusuns[$rw - 1],
                    'nama_ketua'  => $ketuaRT[$i],
                    'no_hp'       => '08' . rand(1000000000, 9999999999),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
                $i++;
            }
        }
        RtRw::insert($rtrwData);

        KontakPenting::insert([
            ['nama' => 'Kantor Desa Marga Mulya', 'kategori' => 'kantor',    'nomor' => '(0561) 123-456', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Puskesmas Pembantu Toho', 'kategori' => 'kesehatan', 'nomor' => '(0561) 234-567', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Polsek Toho',              'kategori' => 'keamanan',  'nomor' => '110',             'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Pemadam Kebakaran',         'kategori' => 'darurat',   'nomor' => '113',             'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

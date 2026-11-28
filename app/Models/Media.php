<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// tabel polimorfik untuk semua foto/video
class Media extends Model
{
    protected $table = 'media';
    protected $fillable = [
        'model_type', 'model_id', 'path', 'caption', 'mime_type',
        'kategori_galeri', 'is_galeri', 'urutan', 'koleksi',
    ];

    public function model() { return $this->morphTo(); }

    public function url(): string
    {
        return str_starts_with($this->path, 'http') ? $this->path : asset('storage/' . $this->path);
    }

    // Kategori foto untuk ditampilkan di galeri (berdasarkan asal fotonya)
    public function kategoriLabel(): string
    {
        $m = $this->model;

        return match (true) {
            $m instanceof Proyek    => 'Proyek Pembangunan' . match ($m->status) {
                'berjalan' => ' · Sedang Berlangsung',
                'selesai'  => ' · Selesai',
                default    => ' · Direncanakan',
            },
            $m instanceof Berita    => $m->kategori === 'pengumuman' ? 'Pengumuman Desa' : 'Berita Desa',
            $m instanceof Potensi   => 'Potensi Desa',
            $m instanceof Umkm, $m instanceof Produk => 'UMKM Desa',
            $m instanceof Fasilitas => 'Fasilitas Desa',
            $m instanceof Agenda    => 'Kegiatan Desa',
            default                 => $this->kategori_galeri ? ucfirst($this->kategori_galeri) : 'Dokumentasi Desa',
        };
    }

    // Foto ini tentang apa: keterangan foto, atau judul/nama dari asal fotonya
    public function judulFoto(): ?string
    {
        $m = $this->model;

        return $this->caption
            ?: ($m?->judul ?? $m?->nama ?? $m?->nama_usaha ?? null);
    }
}

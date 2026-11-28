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
}

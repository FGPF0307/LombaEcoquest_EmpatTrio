<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkm';
    protected $fillable = [
        'nama_usaha', 'slug', 'pemilik', 'kategori', 'no_wa', 'alamat', 'deskripsi', 'is_aktif',
    ];

    public function produk() { return $this->hasMany(Produk::class); }
    public function media()  { return $this->morphMany(Media::class, 'model'); }
    public function foto()   { return $this->morphOne(Media::class, 'model')->where('koleksi', 'foto'); }
}

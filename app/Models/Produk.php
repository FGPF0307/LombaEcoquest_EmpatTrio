<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $fillable = [
        'umkm_id', 'nama', 'slug', 'harga', 'satuan', 'deskripsi', 'is_tersedia', 'is_featured',
    ];

    public function umkm()  { return $this->belongsTo(Umkm::class); }
    public function media() { return $this->morphMany(Media::class, 'model'); }
    public function foto()  { return $this->morphOne(Media::class, 'model')->where('koleksi', 'foto'); }
}

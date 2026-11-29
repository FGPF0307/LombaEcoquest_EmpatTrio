<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Potensi extends Model
{
    protected $table = 'potensi';
    protected $fillable = [
        'tipe', 'nama', 'slug', 'ringkasan', 'deskripsi', 'lokasi',
        'jam_buka', 'harga_tiket', 'jadwal_pentas', 'kontak',
        'latitude', 'longitude', 'is_featured',
    ];

    public function media()     { return $this->morphMany(Media::class, 'model'); }
    public function thumbnail() { return $this->morphOne(Media::class, 'model')->where('koleksi', 'thumbnail'); }
}

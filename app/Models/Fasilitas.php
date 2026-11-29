<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $fillable = [
        'nama', 'kategori', 'jenis', 'jumlah', 'kondisi',
        'alamat', 'deskripsi', 'jam_operasional', 'latitude', 'longitude',
    ];

    public function media() { return $this->morphMany(Media::class, 'model'); }
}

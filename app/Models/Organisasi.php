<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    protected $table = 'organisasi';
    protected $fillable = [
        'nama', 'singkatan', 'jenis', 'ketua', 'jumlah_anggota', 'deskripsi', 'kegiatan_rutin', 'urutan',
    ];
}

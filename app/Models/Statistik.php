<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    protected $table = 'statistik';
    protected $fillable = [
        'kategori', 'kelompok', 'label', 'kolom', 'nilai', 'satuan', 'tahun', 'urutan',
    ];
}

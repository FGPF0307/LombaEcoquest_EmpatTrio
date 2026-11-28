<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontakPenting extends Model
{
    protected $table = 'kontak_penting';
    protected $fillable = ['nama', 'kategori', 'nomor', 'keterangan', 'urutan'];
}

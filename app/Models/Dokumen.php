<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $fillable = ['judul', 'kategori', 'nomor', 'tahun', 'path_file', 'unduhan', 'is_publik'];
}

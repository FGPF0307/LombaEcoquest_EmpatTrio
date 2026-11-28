<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = [
        'nama', 'slug', 'deskripsi', 'syarat', 'estimasi_waktu', 'biaya', 'urutan', 'is_aktif',
    ];

    public function isian() { return $this->hasMany(IsianLayanan::class); }
}

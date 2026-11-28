<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApbdesRincian extends Model
{
    protected $table = 'apbdes_rincian';
    protected $fillable = ['apbdes_id', 'jenis', 'uraian', 'anggaran', 'realisasi', 'urutan'];

    public function apbdes() { return $this->belongsTo(Apbdes::class); }
}

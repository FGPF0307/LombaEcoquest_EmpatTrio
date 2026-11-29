<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apbdes extends Model
{
    protected $table = 'apbdes';
    protected $fillable = [
        'tahun', 'pembiayaan_penerimaan', 'pembiayaan_pengeluaran', 'keterangan',
    ];

    public function rincian() { return $this->hasMany(ApbdesRincian::class); }
    public function proyek()  { return $this->hasMany(Proyek::class); }

    public function totalPendapatan()
    {
        return $this->rincian()->where('jenis', 'pendapatan')->sum('anggaran');
    }

    public function totalBelanja()
    {
        return $this->rincian()->where('jenis', 'belanja')->sum('anggaran');
    }
}

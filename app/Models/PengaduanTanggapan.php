<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanTanggapan extends Model
{
    protected $table = 'pengaduan_tanggapan';
    protected $fillable = ['pengaduan_id', 'user_id', 'isi'];

    public function pengaduan() { return $this->belongsTo(Pengaduan::class); }
    public function admin()     { return $this->belongsTo(User::class, 'user_id'); }
}

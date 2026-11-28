<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'proyek';
    protected $fillable = [
        'apbdes_id', 'nama', 'slug', 'bidang', 'deskripsi', 'lokasi',
        'latitude', 'longitude', 'sumber_dana', 'anggaran', 'realisasi',
        'pelaksana', 'tanggal_mulai', 'tanggal_selesai', 'tahun', 'status', 'progres',
    ];

    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function apbdes()    { return $this->belongsTo(Apbdes::class); }
    public function progres()   { return $this->hasMany(ProyekProgres::class)->orderByDesc('tanggal'); }
    public function pengaduan() { return $this->hasMany(Pengaduan::class); }
    public function media()     { return $this->morphMany(Media::class, 'model'); }
}

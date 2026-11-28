<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agenda';
    protected $fillable = [
        'judul', 'penyelenggara', 'deskripsi',
        'tanggal_mulai', 'tanggal_selesai', 'waktu',
        'lokasi', 'is_rutin', 'pola_rutin',
    ];

    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];
}

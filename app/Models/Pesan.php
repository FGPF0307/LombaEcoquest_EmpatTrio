<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';
    protected $fillable = ['nama', 'email', 'telepon', 'subjek', 'isi', 'is_baca', 'is_balas', 'dibalas_at'];
    protected $casts = ['dibalas_at' => 'datetime'];
}

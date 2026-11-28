<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';
    protected $fillable = ['ip_address', 'halaman', 'referrer', 'kunjungan_at'];
    protected $casts = ['kunjungan_at' => 'datetime'];
}

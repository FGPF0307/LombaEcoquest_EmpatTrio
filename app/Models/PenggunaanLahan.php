<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggunaanLahan extends Model
{
    protected $table = 'penggunaan_lahan';
    protected $fillable = ['jenis', 'luas_ha', 'urutan'];
}

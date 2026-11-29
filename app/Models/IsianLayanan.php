<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsianLayanan extends Model
{
    protected $table = 'isian_layanan';
    protected $fillable = [
        'layanan_id', 'nama', 'nik', 'no_hp', 'email', 'alamat', 'keterangan', 'status',
    ];

    public function layanan() { return $this->belongsTo(Layanan::class); }
}

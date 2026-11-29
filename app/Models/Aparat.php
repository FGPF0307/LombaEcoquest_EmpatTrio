<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aparat extends Model
{
    protected $table = 'aparat';
    protected $fillable = [
        'nama', 'jabatan', 'tingkat', 'status', 'jenis_kelamin',
        'pendidikan_terakhir', 'foto', 'urutan', 'tampil_di_struktur',
    ];
}

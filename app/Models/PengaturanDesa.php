<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// pengaturan/profil umum desa (1 baris saja)
class PengaturanDesa extends Model
{
    protected $table = 'pengaturan_desa';

    protected $fillable = [
        'nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'alamat_kantor',
        'telepon', 'whatsapp', 'email', 'jam_layanan', 'tagline',
        'deskripsi_singkat', 'sejarah', 'visi', 'misi',
        'nama_kades', 'foto_kades', 'sambutan_kades',
        'luas_wilayah', 'latitude', 'longitude',
        'instagram', 'facebook', 'youtube',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'kode_tiket', 'proyek_id', 'nama', 'no_hp', 'email',
        'is_anonim', 'kategori', 'judul', 'isi', 'lokasi', 'status',
    ];

    public function proyek()    { return $this->belongsTo(Proyek::class); }
    public function tanggapan() { return $this->hasMany(PengaduanTanggapan::class)->orderBy('created_at'); }
    public function media()     { return $this->morphMany(Media::class, 'model'); }

    // generate tiket ADU-YYMMDD-NNNN
    public static function generateTiket(): string
    {
        $prefix = 'ADU-' . now()->format('ymd') . '-';
        $count  = static::where('kode_tiket', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

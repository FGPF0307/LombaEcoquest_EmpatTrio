<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = [
        'nama', 'slug', 'deskripsi', 'syarat', 'prosedur', 'estimasi_waktu', 'waktu', 'biaya', 'urutan', 'is_aktif',
    ];

    public function isian() { return $this->hasMany(IsianLayanan::class); }

    // Form admin memakai nama isian "waktu"; di database kolomnya "estimasi_waktu".
    protected function waktu(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->estimasi_waktu,
            set: fn ($value) => ['estimasi_waktu' => $value],
        );
    }

    // Teks multi-baris (syarat/prosedur) → daftar butir, baris kosong dibuang
    public static function butir(?string $teks): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $teks))
            ->map(fn ($b) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s*/u', '', $b)))
            ->filter()->values()->all();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyekProgres extends Model
{
    protected $table = 'proyek_progres';
    protected $fillable = ['proyek_id', 'tanggal', 'persen', 'deskripsi'];
    protected $casts = ['tanggal' => 'date'];

    public function proyek() { return $this->belongsTo(Proyek::class); }
}

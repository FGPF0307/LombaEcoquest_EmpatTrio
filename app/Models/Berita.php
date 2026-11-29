<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $fillable = [
        'user_id', 'judul', 'slug', 'kategori', 'ringkasan',
        'isi', 'status', 'published_at', 'is_featured',
    ];

    protected $casts = ['published_at' => 'datetime', 'is_featured' => 'boolean'];

    public function penulis()    { return $this->belongsTo(User::class, 'user_id'); }
    public function media()      { return $this->morphMany(Media::class, 'model'); }
    public function thumbnail()  { return $this->morphOne(Media::class, 'model')->where('koleksi', 'thumbnail'); }

    public function scopeTerbit($q) { return $q->where('status', 'terbit'); }
}

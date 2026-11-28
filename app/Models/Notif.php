<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notif extends Model
{
    protected $table = 'notif';
    protected $fillable = ['judul', 'isi', 'tipe', 'url', 'is_baca'];
}

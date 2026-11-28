<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RtRw extends Model
{
    protected $table = 'rt_rw';
    protected $fillable = ['rw', 'rt', 'dusun', 'nama_ketua', 'no_hp'];
}

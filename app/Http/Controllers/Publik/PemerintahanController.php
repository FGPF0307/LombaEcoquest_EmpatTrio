<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Aparat;
use App\Models\RtRw;
use App\Models\Layanan;

class PemerintahanController extends Controller
{
    public function index()
    {
        return view('pemerintahan', [
            'aparat'  => Aparat::orderBy('urutan')->get(),
            'rtrw'    => RtRw::orderBy('rw')->orderBy('rt')->get(),
            'layanan' => Layanan::where('is_aktif', true)->orderBy('urutan')->get(),
        ]);
    }
}

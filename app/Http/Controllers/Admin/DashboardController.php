<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pesan;
use App\Models\Pengaduan;
use App\Models\Pengunjung;
use App\Models\Proyek;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'berita'    => Berita::count(),
                'pengaduan' => Pengaduan::count(),
                'pesan'     => Pesan::whereNull('dibalas_at')->count(),
                'pengunjung' => Pengunjung::whereDate('created_at', today())->count(),
            ],
            'pengaduan_terbaru' => Pengaduan::latest()->take(5)->get(),
            'pesan_terbaru'     => Pesan::latest()->take(5)->get(),
        ]);
    }
}

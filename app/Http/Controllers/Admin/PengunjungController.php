<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengunjung;
use Illuminate\Support\Facades\DB;

class PengunjungController extends Controller
{
    public function index()
    {
        return view('admin.pengunjung.index', [
            'total'   => Pengunjung::count(),
            'hari'    => Pengunjung::whereDate('created_at', today())->count(),
            'minggu'  => Pengunjung::where('created_at', '>=', now()->subWeek())->count(),
            'grafik'  => Pengunjung::select(DB::raw('DATE(created_at) as tgl'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('tgl')->orderBy('tgl')->pluck('total', 'tgl'),
            'halaman' => Pengunjung::select('halaman', DB::raw('count(*) as total'))
                ->groupBy('halaman')->orderByDesc('total')->take(10)->get(),
        ]);
    }
}

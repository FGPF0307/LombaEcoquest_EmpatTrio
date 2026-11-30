<?php

namespace App\Providers;

use App\Models\PengaturanDesa;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    private ?PengaturanDesa $desa = null;

    public function register(): void {}

    public function boot(): void
    {
        // $desa dibagikan ke semua view, tapi baru diambil dari database saat ada halaman yang dirender.
        // Dulu diambil langsung saat boot, sehingga `composer install` / `php artisan ...` ikut gagal
        // kalau database belum dibuat atau belum diatur (mis. saat pertama deploy ke server).
        View::composer('*', function ($view) {
            if (! array_key_exists('desa', $view->getData())) {
                $view->with('desa', $this->desa ??= $this->ambilPengaturanDesa());
            }
        });
    }

    private function ambilPengaturanDesa(): PengaturanDesa
    {
        try {
            if (Schema::hasTable('pengaturan_desa')) {
                return PengaturanDesa::first() ?? new PengaturanDesa();
            }
        } catch (Throwable $e) {
            report($e); // database belum siap — tetap tampilkan halaman dengan data kosong
        }

        return new PengaturanDesa();
    }
}

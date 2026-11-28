<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\PengaturanDesa;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (Schema::hasTable('pengaturan_desa')) {
            $desa = PengaturanDesa::first() ?? new PengaturanDesa();
        } else {
            $desa = new PengaturanDesa();
        }
        View::share('desa', $desa);
    }
}

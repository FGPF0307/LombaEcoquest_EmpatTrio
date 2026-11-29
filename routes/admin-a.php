<?php

// Admin bagian A: Dashboard, Berita, Galeri, Statistik, Fasilitas, APBDes, Proyek

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\ApbdesController;
use App\Http\Controllers\Admin\ProyekController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', BeritaController::class);
    Route::resource('galeri', GaleriController::class);
    // harus sebelum resource supaya tidak dianggap statistik/{id}
    Route::put('statistik/simpan-semua', [StatistikController::class, 'simpanSemua'])->name('statistik.simpan-semua');
    Route::resource('statistik', StatistikController::class);
    // nama parameter ditetapkan manual: tanpa ini Laravel membuatnya {fasilita} dan tidak cocok dengan $fasilitas di controller
    Route::resource('fasilitas', FasilitasController::class)->parameters(['fasilitas' => 'fasilitas']);
    Route::resource('apbdes', ApbdesController::class);

    Route::resource('proyek', ProyekController::class);
    Route::post('proyek/{proyek}/progres', [ProyekController::class, 'tambahProgres'])->name('proyek.progres');
    Route::delete('proyek/{proyek}/media/{media}', [ProyekController::class, 'hapusMedia'])->name('proyek.hapus-media');
});

<?php

// Halaman publik bagian A: Beranda, Profil, Berita, Galeri, Infografis

use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\ProfilController;
use App\Http\Controllers\Publik\BeritaController;
use App\Http\Controllers\Publik\GaleriController;
use App\Http\Controllers\Publik\InfografikController;
use App\Http\Controllers\Publik\PemerintahanController;
use App\Http\Controllers\Publik\KabarController;
use App\Http\Controllers\Publik\TransparansiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('index');
    Route::get('/visi-misi', [ProfilController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/sejarah', [ProfilController::class, 'sejarah'])->name('sejarah');
    Route::get('/perangkat', [ProfilController::class, 'perangkat'])->name('perangkat');
    Route::get('/batas-wilayah', [ProfilController::class, 'batasWilayah'])->name('batas-wilayah');
});

Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('index');
    Route::get('/{slug}', [BeritaController::class, 'show'])->name('show');
});

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

Route::get('/pemerintahan', [PemerintahanController::class, 'index'])->name('pemerintahan');

Route::get('/kabar', [KabarController::class, 'index'])->name('kabar');
Route::get('/kabar/{slug}', [KabarController::class, 'show'])->name('kabar.show');

Route::get('/transparansi', [TransparansiController::class, 'index'])->name('transparansi');

Route::prefix('infografis')->name('infografis.')->group(function () {
    Route::get('/', [InfografikController::class, 'index'])->name('index');
    Route::get('/apbdes', [InfografikController::class, 'apbdes'])->name('apbdes');
    Route::get('/proyek', [InfografikController::class, 'proyek'])->name('proyek');
    Route::get('/proyek/{slug}', [InfografikController::class, 'proyekDetail'])->name('proyek.detail');
});

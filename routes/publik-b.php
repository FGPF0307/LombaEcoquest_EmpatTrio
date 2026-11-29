<?php

// Halaman publik bagian B: Fasilitas, Potensi, UMKM, Pengaduan, Layanan, Kontak

use App\Http\Controllers\Publik\FasilitasController;
use App\Http\Controllers\Publik\PotensiController;
use App\Http\Controllers\Publik\UmkmController;
use App\Http\Controllers\Publik\PengaduanController;
use App\Http\Controllers\Publik\LayananController;
use App\Http\Controllers\Publik\KontakController;
use Illuminate\Support\Facades\Route;

Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas');

Route::prefix('potensi')->name('potensi.')->group(function () {
    Route::get('/', [PotensiController::class, 'index'])->name('index');
    Route::get('/{slug}', [PotensiController::class, 'show'])->name('show');
});

Route::prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/', [UmkmController::class, 'index'])->name('index');
    Route::get('/{slug}', [UmkmController::class, 'show'])->name('show');
});

Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('index');
    Route::post('/', [PengaduanController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('store');
    Route::get('/{kode}', [PengaduanController::class, 'show'])->name('show');
});

Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/', [LayananController::class, 'index'])->name('index');
    Route::get('/{slug}', [LayananController::class, 'show'])->name('show');
    Route::post('/{slug}', [LayananController::class, 'ajukan'])->name('ajukan');
});

// /kontak redirect ke /pengaduan#kontak (301)
Route::redirect('/kontak', '/pengaduan#kontak', 301)->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

Route::get('/dokumen', [KontakController::class, 'dokumen'])->name('dokumen');
Route::get('/dokumen/{id}/unduh', [KontakController::class, 'unduh'])->name('dokumen.unduh');
Route::get('/agenda', [KontakController::class, 'agenda'])->name('agenda');

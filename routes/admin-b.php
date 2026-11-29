<?php

// Admin bagian B: UMKM, Potensi, Pengaduan, Layanan, Perangkat, Profil, Pesan, Pengunjung, Users

use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\PotensiController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\PerangkatController;
use App\Http\Controllers\Admin\ProfilDesaController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\PengunjungController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\OrganisasiController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\BannerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('umkm', UmkmController::class);
    Route::resource('potensi', PotensiController::class);

    Route::resource('pengaduan', PengaduanController::class)->only(['index', 'show']);
    Route::post('pengaduan/{pengaduan}/tanggapan', [PengaduanController::class, 'tanggapan'])->name('pengaduan.tanggapan');

    Route::resource('layanan', LayananController::class);
    Route::resource('perangkat', PerangkatController::class);
    Route::get('profil', [ProfilDesaController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilDesaController::class, 'update'])->name('profil.update');

    Route::resource('pesan', PesanController::class)->only(['index', 'show', 'destroy']);
    Route::get('pengunjung', [PengunjungController::class, 'index'])->name('pengunjung.index');
    Route::resource('users', UserController::class);
    Route::resource('agenda', AgendaController::class);
    // nama parameter ditetapkan manual supaya cocok dengan $organisasi di controller
    Route::resource('organisasi', OrganisasiController::class)->except('show')->parameters(['organisasi' => 'organisasi']);
    Route::resource('dokumen', DokumenController::class)->parameters(['dokumen' => 'dokumen']); // tanpa ini jadi {dokuman}
    Route::resource('banner', BannerController::class);
});

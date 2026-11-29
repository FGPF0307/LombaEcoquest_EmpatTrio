<?php

use Illuminate\Support\Facades\Route;

// Split route files — publik dan admin
require base_path('routes/publik-a.php');
require base_path('routes/publik-b.php');
require base_path('routes/admin-a.php');
require base_path('routes/admin-b.php');

// Auth
Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store'])->name('admin.login')->middleware('guest');
Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');
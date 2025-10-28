<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\HomeController; // Import HomeController
use App\Http\Controllers\Auth\AuthenticatedSessionController; // Import AuthenticatedSessionController

// Rute 'welcome' biarkan saja
Route::get('/', function () {
    return view('welcome');
});

/* * Rute '/dashboard' bawaan Breeze kita bajak.
 * 'auth' dan 'verified' memastikan user sudah login & email terverifikasi.
 * Rute ini akan melempar user ke HomeController.
*/
Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

/*
 * GRUP RUTE ADMIN
 * Hanya bisa diakses oleh user yang lolos middleware 'auth' DAN 'admin'.
 * Semua rute di dalam sini akan memiliki prefix /admin
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Rute: /admin/dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('tarif', TarifController::class);

    // Nanti kita tambahkan rute CRUD pelanggan, dll di sini
    // Route::get('/pelanggan', ...)->name('pelanggan.index');
});

/*
 * GRUP RUTE PELANGGAN
 * Hanya bisa diakses oleh user yang lolos middleware 'auth' DAN 'pelanggan'.
 * Semua rute di dalam sini akan memiliki prefix /pelanggan
*/
Route::middleware(['auth', 'pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    
    // Rute: /pelanggan/dashboard
    Route::get('/dashboard', function () {
        return view('pelanggan.dashboard');
    })->name('dashboard');
    
    // Nanti kita tambahkan rute pengaduan, lihat tagihan, dll di sini
    // Route::get('/pengaduan', ...)->name('pengaduan.index');
});

/* * Rute Profile bawaan Breeze.
 * Kita biarkan di luar grup agar Admin dan Pelanggan bisa edit profile.
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->middleware('auth')
                ->name('logout');

// Ini adalah rute auth (login, register, dll) yang dibuat oleh Breeze
require __DIR__.'/auth.php';
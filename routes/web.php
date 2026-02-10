<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Import Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPinjam; 

// Import Petugas Controllers
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPinjam;

// Import Peminjam Controllers
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlat;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD UTAMA
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        if ($role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role == 'petugas') {
            return redirect()->route('petugas.dashboard');
        } else {
            return view('peminjam.dashboard');
        }
    })->name('dashboard');

    // ==================== ROUTE UNTUK ADMIN ====================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('alat', AdminAlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);
        Route::get('/log', [LogController::class, 'index'])->name('log');

        // Peminjaman (Resource otomatis buat admin.peminjaman.index)
        Route::resource('peminjaman', AdminPinjam::class);
        
        // BENERIN DI SINI: Nama rute diganti jadi .index supaya sidebar nggak error
        Route::get('/pengembalian', [AdminPinjam::class, 'monitor'])->name('pengembalian.index');
    });

    // ==================== ROUTE UNTUK PETUGAS ====================
Route::prefix('petugas')->name('petugas.')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('petugas.dashboard');
    })->name('dashboard');
    Route::get('/peminjaman', [PetugasPinjam::class, 'index'])->name('peminjaman.index');
    Route::patch('/peminjaman/{id}/setujui', [PetugasPinjam::class, 'setujui'])->name('peminjaman.setujui');
    Route::patch('/peminjaman/{id}/tolak', [PetugasPinjam::class, 'tolak'])->name('peminjaman.tolak');
    Route::get('/pengembalian', [PetugasPinjam::class, 'monitor'])->name('pengembalian.monitor');
    Route::get('/laporan', [PetugasPinjam::class, 'report'])->name('laporan');
});

    // ==================== ROUTE UNTUK PEMINJAM ====================
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/alat', [PeminjamAlat::class, 'index'])->name('alat.index');
        Route::post('/alat/{id}/pinjam', [PeminjamAlat::class, 'store'])->name('alat.pinjam');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
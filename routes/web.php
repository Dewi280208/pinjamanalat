<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPinjam; 

// Petugas Controllers
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\Petugas\LaporanController;

// Peminjam Controllers
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlat;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD REDIRECTOR
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        if ($role == 'admin') return redirect()->route('admin.dashboard');
        if ($role == 'petugas') return redirect()->route('petugas.dashboard');
        return view('peminjam.dashboard');
    })->name('dashboard');

    // ==================== ROUTE UNTUK ADMIN ====================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('alat', AdminAlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);
        Route::get('/log', [LogController::class, 'index'])->name('log');
        Route::resource('peminjaman', AdminPinjam::class);
        Route::get('/pengembalian', [AdminPinjam::class, 'monitor'])->name('pengembalian.index');
    });

    // ==================== ROUTE UNTUK PETUGAS ====================
    Route::prefix('petugas')->name('petugas.')->group(function () {
      
        Route::get('/dashboard', function () {
            $pendingCount = \App\Models\Peminjaman::where('status', 'pending')->count();
            $activeLoanCount = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
            $waitingReturnCount = \App\Models\Peminjaman::where('status', 'kembali')->count();
            $totalDenda = \App\Models\Peminjaman::sum('denda'); 

            return view('petugas.dashboard', compact(
                'pendingCount', 
                'activeLoanCount', 
                'waitingReturnCount',
                'totalDenda'
            ));
        })->name('dashboard');

        // Manajemen Peminjaman
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::patch('/peminjaman/{id_peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('/peminjaman/{id_peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');

        // Manajemen Pengembalian
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/monitor', [PengembalianController::class, 'index'])->name('pengembalian.monitor');
        Route::post('/pengembalian/{id_peminjaman}/proses', [PengembalianController::class, 'store'])->name('pengembalian.store');

        // --- BAGIAN LAPORAN (DIPERBAIKI) ---
        // PENTING: Taruh route 'cetak' DI ATAS route 'index' kalau pakai parameter
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/index', [LaporanController::class, 'index']); // Fallback saja
    });

    // ==================== ROUTE UNTUK PEMINJAM ====================
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/alat', [PeminjamAlat::class, 'index'])->name('alat.index');
        Route::post('/alat/{id}/pinjam', [PeminjamAlat::class, 'store'])->name('alat.pinjam');
        Route::get('/peminjaman', [PeminjamAlat::class, 'history'])->name('peminjaman.index');
    });

    // Profile Settings
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';
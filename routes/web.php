<?php

use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPinjam;
use App\Http\Controllers\Admin\PengembalianController as AdminKembali; // Tambahkan ini
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlat;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPinjam;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporan;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPinjam;
use App\Http\Controllers\Petugas\PengembalianController as PetugasKembali;
use App\Http\Controllers\ProfileController;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==================== REDIRECT AWAL ====================
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD GLOBAL (Auto-redirect sesuai role)
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        if ($role == 'admin') return redirect()->route('admin.dashboard');
        if ($role == 'petugas') return redirect()->route('petugas.dashboard');
        return redirect()->route('peminjam.dashboard');
    })->name('dashboard');

    // ==================== ADMIN ROUTES ====================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalStok'     => Alat::sum('stok'),
                'tersediaCount' => Alat::where('stok', '>', 0)->count(),
                'dipinjamCount' => Peminjaman::whereIn('status', ['dipinjam', 'DIPINJAM'])->count(),
                'totalDenda'    => Peminjaman::where('denda', '>', 0)->sum('denda'),
            ]);
        })->name('dashboard');

        Route::resource('alat', AdminAlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);
        
        // Monitoring & Transaksi Pinjam
        Route::get('/monitoring-peminjaman', [AdminPinjam::class, 'monitor'])->name('peminjaman.monitor');
        Route::post('/peminjaman/{id_peminjaman}/konfirmasi', [AdminPinjam::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
        Route::post('/peminjaman/{id_peminjaman}/bayar-denda', [AdminPinjam::class, 'bayarDenda'])->name('peminjaman.bayarDenda');
        Route::resource('peminjaman', AdminPinjam::class)->parameters(['peminjaman' => 'id_peminjaman']);
        
        // Riwayat Pengembalian Admin (Penting agar tidak error)
        Route::get('/pengembalian', [AdminKembali::class, 'index'])->name('pengembalian.index');

        Route::get('/log', [LogController::class, 'index'])->name('log');
        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [AdminLaporan::class, 'cetak'])->name('laporan.cetak');
    });

    // ==================== PETUGAS ROUTES ====================
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::get('/dashboard', function () {
            return view('petugas.dashboard', [
                'pendingCount'       => Peminjaman::whereIn('status', ['pending', 'PENDING'])->count(),
                'activeLoanCount'    => Peminjaman::whereIn('status', ['dipinjam', 'DIPINJAM'])->count(),
                'waitingReturnCount' => Peminjaman::whereIn('status', ['PROSES KEMBALI', 'kembali'])->count(),
                'totalDenda'         => Peminjaman::where('denda', '>', 0)->sum('denda'),
            ]);
        })->name('dashboard');

        // Peminjaman Petugas
        Route::get('/peminjaman', [PetugasPinjam::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/{id_peminjaman}/setujui', [PetugasPinjam::class, 'setujui'])->name('peminjaman.setujui');
        Route::post('/peminjaman/{id_peminjaman}/tolak', [PetugasPinjam::class, 'tolak'])->name('peminjaman.tolak');

        // Pengembalian & Laporan Petugas
        Route::get('/pengembalian', [PetugasKembali::class, 'index'])->name('pengembalian.index');
        Route::post('/pengembalian/{id_peminjaman}/proses', [PetugasKembali::class, 'store'])->name('pengembalian.store');
        
        Route::get('/laporan', [PetugasLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [PetugasLaporan::class, 'cetak'])->name('laporan.cetak');
    });

    // ==================== PEMINJAM ROUTES ====================
    Route::prefix('peminjam')->name('peminjam.')->middleware('role:peminjam')->group(function () {
        Route::get('/dashboard', function () {
            return view('peminjam.dashboard', [
                'totalAlat'        => Alat::count(),
                'pinjamanAktif'    => Peminjaman::where('id_user', Auth::id())->whereIn('status', ['dipinjam', 'DIPINJAM'])->count(),
                'menungguValidasi' => Peminjaman::where('id_user', Auth::id())->whereIn('status', ['pending', 'PENDING'])->count(),
            ]);
        })->name('dashboard');

        Route::get('/alat', [PeminjamAlat::class, 'index'])->name('alat.index');
        Route::post('/alat/pinjam', [PeminjamPinjam::class, 'pinjam'])->name('peminjaman.store'); 
        Route::get('/peminjaman', [PeminjamPinjam::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/{id_peminjaman}/kembalikan', [PeminjamPinjam::class, 'kembalikan'])->name('peminjaman.kembalikan');
    });

    // ==================== PROFILE ROUTES ====================
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';
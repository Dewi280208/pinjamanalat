<?php

use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPinjam;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlat;
use App\Http\Controllers\Petugas\LaporanController as PetugasLaporan;
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirection awal
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD LOGIC (Multi-role)
    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        $userId = Auth::id();

        if ($role == 'admin') return app(AdminDashboard::class)->index();

        if ($role == 'petugas') {
            return view('petugas.dashboard', [
                'pendingCount'       => Peminjaman::whereIn('status', ['pending', 'PENDING'])->count(),
                'activeLoanCount'    => Peminjaman::whereIn('status', ['dipinjam', 'DIPINJAM'])->count(),
                'waitingReturnCount' => Peminjaman::whereIn('status', ['kembali', 'KEMBALI'])->count(),
                'totalDenda'         => Peminjaman::where('status_denda', 'belum_bayar')->sum('denda'),
            ]);
        }

        return view('peminjam.dashboard', [
            'totalAlat'        => Alat::count(),
            'pinjamanAktif'    => Peminjaman::where('id_user', $userId)->whereIn('status', ['dipinjam', 'DIPINJAM'])->count(),
            'menungguValidasi' => Peminjaman::where('id_user', $userId)->whereIn('status', ['pending', 'PENDING'])->count(),
        ]);
    })->name('dashboard');

    // ==================== ADMIN ROUTES ====================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', fn() => redirect()->route('dashboard'))->name('dashboard');
        
        // Resource alat & kategori
        Route::resource('alat', AdminAlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);

        // FIX: Tambahkan parameter mapping agar DELETE & EDIT mengenali id_peminjaman
        Route::resource('peminjaman', AdminPinjam::class)->parameters([
            'peminjaman' => 'id_peminjaman'
        ]);
        
        Route::get('/log', [LogController::class, 'index'])->name('log');
        Route::get('/monitoring-pengembalian', [AdminPinjam::class, 'monitor'])->name('pengembalian.index');
        
        Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [AdminLaporan::class, 'cetak'])->name('laporan.cetak');
        Route::post('/laporan/bayar/{id}', [AdminLaporan::class, 'bayarDenda'])->name('laporan.bayar');
    });

    // ==================== PETUGAS ROUTES ====================
    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::get('/dashboard', fn() => redirect()->route('dashboard'))->name('dashboard');
        
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::patch('/peminjaman/{id_peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('/peminjaman/{id_peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('/pengembalian/{id_peminjaman}/proses', [PengembalianController::class, 'store'])->name('pengembalian.store');
        
        Route::get('/laporan', [PetugasLaporan::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [PetugasLaporan::class, 'cetak'])->name('laporan.cetak');
        Route::post('/laporan/bayar/{id}', [PetugasLaporan::class, 'bayarDenda'])->name('laporan.bayar');
    });

    // ==================== PEMINJAM ROUTES ====================
    Route::prefix('peminjam')->name('peminjam.')->middleware('role:peminjam')->group(function () {
        Route::get('/alat', [PeminjamAlat::class, 'index'])->name('alat.index');
        Route::post('/alat/{id}/pinjam', [PeminjamAlat::class, 'store'])->name('alat.pinjam');
        Route::get('/peminjaman', [PeminjamAlat::class, 'history'])->name('peminjaman.index');
    });

    // ==================== PROFILE ====================
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';
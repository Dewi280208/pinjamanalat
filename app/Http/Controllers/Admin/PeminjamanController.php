<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian; // WAJIB Import ini!
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Untuk halaman Daftar Peminjaman
        $peminjaman = Peminjaman::with(['user', 'alat'])->get(); 
        return view('admin.peminjaman.index', compact('peminjaman')); 
    }

    public function monitor()
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }
}
<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman; // Pastikan Model ini sudah lo buat
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Fungsi index inilah yang bikin eror kalau gak ada
    public function index()
    {
        // Ambil data peminjaman buat ditampilin di tabel
        $peminjaman = Peminjaman::with(['user', 'alat'])->get();
        
        // Arahkan ke file yang ada di folder petugas/peminjaman
        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    // Fungsi buat monitor pengembalian
    public function monitor()
    {
        $peminjaman = Peminjaman::where('status', 'dipinjam')->get();
        return view('petugas.pengembalian.index', compact('peminjaman'));
    }

    // Fungsi buat cetak laporan
    public function report()
    {
        $peminjaman = Peminjaman::all();
        return view('petugas.laporan.index', compact('peminjaman'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // Load relasi kategori juga agar kolom kategori di tabel terisi
        $query = Peminjaman::with(['user', 'alat.kategori']);

        // 1. Filter Pencarian Teks
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%");
                })->orWhereHas('alat', function ($aq) use ($search) {
                    $aq->where('nama_alat', 'like', "%{$search}%");
                });
            });
        }

        // 2. Filter Berdasarkan Bulan (Menyamakan dengan menu Petugas)
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_pinjam', $request->month);
        }

        $peminjamans = $query->orderByDesc('tanggal_pinjam')->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function monitor(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjaman.user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%");
                })->orWhereHas('peminjaman.alat', function ($aq) use ($search) {
                    $aq->where('nama_alat', 'like', "%{$search}%");
                });
            });
        }

        // Filter bulan untuk monitoring pengembalian
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_dikembalikan', $request->month);
        }

        $pengembalian = $query->orderByDesc('tanggal_dikembalikan')->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }
}
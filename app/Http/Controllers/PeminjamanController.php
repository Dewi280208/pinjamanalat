<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman; // Pastikan Model Peminjaman sudah ada
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan daftar permintaan peminjaman
     */
    public function index()
    {
        // Mengambil data peminjaman beserta relasi user dan alat
        // Kita urutkan dari yang terbaru (latest)
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->paginate(10);
        
        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    /**
     * Fungsi untuk menyetujui peminjaman
     */
    public function setujui($id)
    {
        $pj = Peminjaman::findOrFail($id);
        
        // Update status jadi dipinjam
        $pj->update([
            'status' => 'dipinjam'
        ]);

        return back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    /**
     * Fungsi untuk menolak peminjaman
     */
    public function tolak($id)
    {
        $pj = Peminjaman::findOrFail($id);
        
        $pj->update([
            'status' => 'ditolak'
        ]);

        return back()->with('error', 'Peminjaman telah ditolak.');
    }
}
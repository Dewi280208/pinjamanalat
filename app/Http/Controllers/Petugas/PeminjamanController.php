<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    
    public function index(Request $request)
    {
        
        $query = Peminjaman::with(['user', 'alat.kategori', 'pengembalian']);

        // 1. Filter Pencarian (Nama Peminjam atau Nama Alat)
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

        // 2. Filter Berdasarkan Bulan (Bukan lagi rentang tanggal ganda)
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_pinjam', $request->month);
        }

        // 3. Filter Berdasarkan Tahun
        if ($request->filled('year')) {
            $query->whereYear('tanggal_pinjam', $request->year);
        }

        // Urutkan berdasarkan update terbaru (data pending masuk paling atas jika baru diupdate)
        $peminjamans = $query->orderByDesc('updated_at')->get();

        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    public function setujui($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        
        // Update status ke 'dipinjam'
        $pinjam->update(['status' => 'dipinjam']);

        // Kurangi stok alat sesuai jumlah yang dipinjam
        if ($pinjam->alat) {
            $pinjam->alat->decrement('stok', $pinjam->jumlah_pinjam ?? 1);
        }

        return back()->with('success', 'Peminjaman berhasil disetujui dan stok telah diperbarui!');
    }

    /**
     * Menolak peminjaman.
     */
    public function tolak($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        
        // Update status ke 'ditolak'
        $pinjam->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman telah ditolak.');
    }
}
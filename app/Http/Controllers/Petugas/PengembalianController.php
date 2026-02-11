<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian; // Pastikan Model Pengembalian sudah dibuat
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // Menampilkan daftar alat yang statusnya 'dipinjam' saja
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->where('status', 'dipinjam')
            ->latest()
            ->get();
            
        return view('petugas.pengembalian.index', compact('peminjamans'));
    }

    // Proses simpan ke tabel pengembalian + Denda
    public function store(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        Pengembalian::create([
            'peminjaman_id' => $id,
            'user_id' => $peminjaman->user_id,
            'tanggal_pengembalian' => now(),
            'denda' => $request->denda ?? 0, // Denda diinput manual petugas
        ]);

        // Update status di tabel peminjaman & kembalikan stok
        $peminjaman->update(['status' => 'kembali']);
        $peminjaman->alat->increment('stok');

        return redirect()->route('pengembalian.monitor')->with('success', 'Alat berhasil dikembalikan!');
    }
}
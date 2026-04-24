<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman; // Pastikan model ini sudah ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->get();

        return view('peminjam.alat.index', compact('alats'));
    }

    public function history()
    {
        $peminjamans = Peminjaman::with(['alat.kategori', 'pengembalian'])
            ->where('id_user', Auth::id())
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('created_at')
            ->get();

        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    // Fungsi baru buat nyimpen pengajuan pinjaman
    public function store(Request $request, $id)
    {
        // 1. Cek dulu alatnya ada atau ngga
        $alat = Alat::findOrFail($id);

   

        // 2. Cek stok, kalau habis jangan kasih pinjam
        if ($alat->stok <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok alat sedang habis!');
        }

        // 3. Simpan ke tabel peminjaman sesuai ERD
        Peminjaman::create([
            'id_user' => Auth::id(), // ID Peminjam yang lagi login
            'id_alat' => $alat->id_alat, // ID Alat yang mau dipinjam
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => now(), // Tanggal hari ini
            'tanggal_kembali' => $request->tanggal_kembali, // Tanggal hari ini
            'status' => 'pending', // Status awal biar di-acc Admin/Petugas
        ]);

        return redirect()->back()->with('success', 'Permintaan pinjam berhasil dikirim. Menunggu persetujuan!');
    }
}

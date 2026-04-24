<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian; 
use App\Models\Peminjaman;
use Carbon\Carbon; 

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan eager loading agar tidak berat saat load data
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        // 1. Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjaman.user', function ($uq) use ($search) {
                    $uq->where('username', 'like', "%{$search}%")
                       ->orWhere('name', 'like', "%{$search}%");
                })->orWhereHas('peminjaman.alat', function ($aq) use ($search) {
                    $aq->where('nama_alat', 'like', "%{$search}%");
                });
            });
        }

        // 2. Filter Bulan & Tahun
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_dikembalikan', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('tanggal_dikembalikan', $request->year);
        }

        $pengembalian = $query->latest('tanggal_dikembalikan')
                              ->latest('created_at')
                              ->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman' 
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        if (strtolower($peminjaman->status) === 'selesai') {
            return back()->with('info', 'Alat ini sudah dikembalikan sebelumnya.');
        }

        // --- LOGIKA DENDA DENGAN TOLERANSI WAKTU ---
        $waktu_sekarang = Carbon::now();
        
        // Set batas kembali ke 23:59:59 agar tidak denda sebelum ganti hari
        $batas_kembali = Carbon::parse($peminjaman->tanggal_kembali)->endOfDay();
        
        $denda = 0;
        $tarif_per_hari = 5000;
        $jumlah_terlambat = 0;

        // Cek jika sudah lewat dari jam 23:59 di hari H
        if ($waktu_sekarang->gt($batas_kembali)) {
            // Hitung selisih hari dari jam 00:00:00 (awal hari) agar denda bulat per hari
            $jumlah_terlambat = $waktu_sekarang->startOfDay()->diffInDays($batas_kembali->startOfDay());
            $denda = $jumlah_terlambat * $tarif_per_hari;
        }

        // 1. Simpan Riwayat Pengembalian
        Pengembalian::updateOrCreate(
            ['id_peminjaman' => $peminjaman->id_peminjaman],
            [
                'id_user' => $peminjaman->id_user,
                'tanggal_dikembalikan' => $waktu_sekarang,
                'denda' => $denda,
                'terlambat' => $jumlah_terlambat,
                'jumlah_kembali' => $peminjaman->jumlah_pinjam,
                'status_kondisi' => $request->status_kondisi ?? 'Baik'
            ]
        );

        // 2. Update Data Peminjaman
        $peminjaman->update([
            'status' => 'selesai',
            'denda' => $denda
        ]);

        // 3. Kembalikan Stok Alat ke Gudang
        if ($peminjaman->alat) {
            $peminjaman->alat->increment('stok', $peminjaman->jumlah_pinjam);
        }

        return redirect()->route('admin.pengembalian.index')
                         ->with('success', 'Transaksi Berhasil! Alat telah diterima dan stok diperbarui.');
    }
}
<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        // 1. AMBIL DATA YANG SEDANG DIAJUKAN (Status: proses_kembali)
        // Ini agar petugas bisa menerima pengembalian dari peminjam
        $perlu_diproses = Peminjaman::with(['user', 'alat'])
            ->where('status', 'proses_kembali')
            ->latest()
            ->get();

        // 2. AMBIL SEMUA RIWAYAT (Data yang sudah Selesai)
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        // Logika Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('peminjaman.user', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })->orWhereHas('peminjaman.alat', function ($sub) use ($search) {
                    $sub->where('nama_alat', 'like', "%{$search}%");
                });
            });
        }

        // Filter Bulan & Tahun
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_dikembalikan', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('tanggal_dikembalikan', $request->year);
        }

        $pengembalian = $query->latest()->get();

        return view('petugas.pengembalian.index', compact('pengembalian', 'perlu_diproses'));
    }

    public function store(Request $request, $id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);

        if (strtolower($peminjaman->status) == 'selesai') {
            return back()->with('error', 'Data sudah selesai.');
        }

        $waktu_sekarang = Carbon::now();
        $batas_kembali = Carbon::parse($peminjaman->tanggal_kembali)->endOfDay();
        
        $terlambat = 0;
        $denda = 0;
        $tarif_denda = 5000;

        // Hitung selisih hari jika melewati batas
        if ($waktu_sekarang->gt($batas_kembali)) {
            $terlambat = (int) $waktu_sekarang->startOfDay()->diffInDays($batas_kembali->startOfDay());
            $denda = $terlambat * $tarif_denda;
        }

        // Simpan ke tabel pengembalian
        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->id(), 
            'tanggal_dikembalikan' => $waktu_sekarang->toDateString(),
            'terlambat' => $terlambat,
            'denda' => $denda,
            'jumlah_kembali' => $peminjaman->jumlah_pinjam,
        ]);

        // Update status di tabel peminjaman
        $peminjaman->update([
            'status' => 'selesai',
            'status_bayar' => $denda > 0 ? 'belum' : 'lunas'
        ]);

        // Kembalikan stok alat
        if ($peminjaman->alat) {
            $peminjaman->alat->increment('stok', $peminjaman->jumlah_pinjam);
        }

        return redirect()->route('petugas.pengembalian.index')
                         ->with('success', 'Alat berhasil diterima dan diverifikasi!');
    }

    public function bayar($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        
        if ($pengembalian->peminjaman) {
            $pengembalian->peminjaman->update([
                'status_bayar' => 'lunas'
            ]);
        }

        return redirect()->back()->with('success', 'Denda berhasil dibayar!');
    }
}
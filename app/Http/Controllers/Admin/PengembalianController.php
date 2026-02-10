<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian; 
use App\Models\Peminjaman;
use App\Models\Alat;
use Carbon\Carbon; 

class PengembalianController extends Controller
{
    public function index()
    {
        // Mengambil data pengembalian untuk ditampilkan di tabel yang kamu buat tadi
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->get();
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function store(Request $request)
    {
        // 1. Cari data peminjaman yang mau dikembalikan
        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        // 2. Hitung keterlambatan menggunakan Carbon
        $tgl_seharusnya_kembali = Carbon::parse($peminjaman->tanggal_kembali);
        $tgl_sekarang = Carbon::now();
        
        $terlambat = 0;
        $denda = 0;
        $tarif_denda = 5000; 

    
        if ($tgl_sekarang->gt($tgl_seharusnya_kembali)) {
            $terlambat = $tgl_sekarang->diffInDays($tgl_seharusnya_kembali);
            $denda = $terlambat * $tarif_denda;
        }

        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->user()->id_user, 
            'tanggal_dikembalikan' => $tgl_sekarang,
            'terlambat' => $terlambat,
            'denda' => $denda,
            'jumlah_kembali' => $peminjaman->jumlah_pinjam
        ]);

        $peminjaman->alat->update(['status' => 'Tersedia']);

        return redirect()->route('admin.pengembalian.index')->with('success', 'Alat berhasil dikembalikan!');
    }
}
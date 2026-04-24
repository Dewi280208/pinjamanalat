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
        
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        // Filter Pencarian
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

        // Filter Bulan & Tahun (Berdasarkan tanggal dikembalikan)
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_dikembalikan', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('tanggal_dikembalikan', $request->year);
        }

        
        $pengembalian = $query->latest()->get();

        return view('petugas.pengembalian.index', compact('pengembalian'));
    }

    public function store(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (strtolower($peminjaman->status) !== 'dipinjam') {
            return back()->with('error', 'Data sudah diproses sebelumnya.');
        }

        $tanggalDikembalikan = Carbon::today();
        $tanggalHarusKembali = $peminjaman->tanggal_kembali ? Carbon::parse($peminjaman->tanggal_kembali) : null;

        $terlambat = 0;
        if ($tanggalHarusKembali && $tanggalDikembalikan->gt($tanggalHarusKembali)) {
            $terlambat = $tanggalDikembalikan->diffInDays($tanggalHarusKembali);
        }

        $dendaPerHari = 5000;
        $denda = max(0, $terlambat * $dendaPerHari);

        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->id(),
            'tanggal_dikembalikan' => $tanggalDikembalikan->toDateString(),
            'terlambat' => $terlambat,
            'denda' => $denda,
            'jumlah_kembali' => $peminjaman->jumlah_pinjam,
        ]);

        $peminjaman->update([
            'status' => 'selesai', // Sesuaikan status dengan admin (selesai)
            'denda' => $denda,
        ]);

        if ($peminjaman->alat) {
            $peminjaman->alat->increment('stok', $peminjaman->jumlah_pinjam);
        }

        return redirect()->route('petugas.pengembalian.index')->with('success', 'Alat berhasil dikembalikan!');
    }
}
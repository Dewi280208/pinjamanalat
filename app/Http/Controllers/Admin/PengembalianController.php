<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengembalian; 
use App\Models\Peminjaman;
use Carbon\Carbon; 

class PengembalianController extends Controller
{
    /**
     * Menampilkan data pengembalian dengan fitur filter terpadu.
     */
    public function index(Request $request)
    {
        // 1. Eager Loading relasi agar query efisien dan tidak berat
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.alat.kategori']);

        // 2. Filter Pencarian: Nama Peminjam atau Nama Alat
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

        // 3. Filter Berdasarkan Bulan (Berdasarkan tanggal dikembalikan)
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_dikembalikan', $request->month);
        }

        // 4. Filter Berdasarkan Tahun (Berdasarkan tanggal dikembalikan)
        if ($request->filled('year')) {
            $query->whereYear('tanggal_dikembalikan', $request->year);
        }

        // 5. Filter Rentang Tanggal Manual (Jika user menggunakan input date)
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_dikembalikan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_dikembalikan', '<=', $request->end_date);
        }

        // Ambil data terbaru di urutan paling atas
        $pengembalian = $query->orderBy('created_at', 'desc')->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Memproses pengembalian alat dan menghitung denda secara otomatis.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman'
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        // Cek jika status sudah dikembalikan sebelumnya
        if (in_array(strtolower($peminjaman->status), ['selesai', 'kembali'])) {
            return back()->with('error', 'Alat ini sudah dikembalikan sebelumnya.');
        }

        $tgl_seharusnya_kembali = Carbon::parse($peminjaman->tanggal_kembali);
        $tgl_sekarang = Carbon::now();
        
        $terlambat = 0;
        $denda = 0;
        $tarif_denda = 5000; 

        // Hitung denda jika hari ini melewati batas rencana kembali
        if ($tgl_sekarang->gt($tgl_seharusnya_kembali)) {
            $terlambat = $tgl_sekarang->diffInDays($tgl_seharusnya_kembali);
            // max(0, ...) memastikan tidak ada nilai negatif jika ada anomali data
            $denda = max(0, $terlambat * $tarif_denda);
        }

        // 1. Buat data di tabel Pengembalian
        Pengembalian::create([
            'id_peminjaman'       => $peminjaman->id_peminjaman,
            'id_user'             => auth()->id(), // Admin/Petugas yang memproses
            'tanggal_dikembalikan' => $tgl_sekarang->toDateString(),
            'terlambat'           => $terlambat,
            'denda'               => $denda,
            'jumlah_kembali'      => $peminjaman->jumlah_pinjam
        ]);

        // 2. Update status dan denda di tabel Peminjaman agar sinkron
        $peminjaman->update([
            'status' => 'selesai',
            'denda'  => $denda
        ]);

        // 3. Tambahkan kembali stok alat
        if ($peminjaman->alat) {
            $peminjaman->alat->increment('stok', $peminjaman->jumlah_pinjam);
        }

        return redirect()->route('admin.pengembalian.index')
                         ->with('success', 'Proses pengembalian berhasil! Stok alat telah diperbarui.');
    }
}
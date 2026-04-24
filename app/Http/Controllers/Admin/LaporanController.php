<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = $this->ambilData($request);
        
        // Menghitung total denda yang belum lunas
        $totalDenda = $laporan->where('status_denda', '!=', 'lunas')->sum('denda'); 

        return view('admin.laporan.index', compact('laporan', 'totalDenda'));
    }

    public function bayarDenda($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            // PERBAIKAN: Update kolom status_denda, bukan kolom status utama
            $peminjaman->update([
                'status_denda' => 'lunas'
            ]);

            return back()->with('success', 'Denda berhasil dilunasi untuk peminjam: ' . ($peminjaman->user->username ?? $peminjaman->user->name));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function cetak(Request $request)
    {
        $laporan = $this->ambilData($request);
        return view('admin.laporan.cetak', compact('laporan'));
    }

    private function ambilData($request)
    {
        // PERBAIKAN: Gunakan whereIn agar status 'Kembali' (dari halaman pengembalian) 
        // dan status 'Selesai' keduanya muncul di laporan.
        $query = Peminjaman::with(['user', 'alat'])
                 ->whereIn('status', ['kembali', 'selesai']);

        if ($request->filled('tgl_harian')) {
            $query->whereDate('tanggal_kembali', $request->tgl_harian);
        }

        if ($request->filled('tgl_bulanan')) {
            $bulan = date('m', strtotime($request->tgl_bulanan));
            $tahun = date('Y', strtotime($request->tgl_bulanan));
            
            $query->whereMonth('tanggal_kembali', $bulan)
                  ->whereYear('tanggal_kembali', $tahun);
        }

        // Gunakan updated_at sebagai cadangan jika tanggal_kembali kosong
        return $query->orderByDesc('updated_at')->get();
    }
}
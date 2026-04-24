<?php

namespace App\Http\Controllers\Petugas; 
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = $this->ambilData($request);
        
        // Perbaikan: Ambil denda yang statusnya BUKAN lunas (menghindari data null tak terbaca)
        $totalDenda = $laporan->where('status_denda', '!=', 'lunas')->sum('denda');

        return view('petugas.laporan.index', compact('laporan', 'totalDenda')); 
    }

    public function bayarDenda($id)
    {
        try {
            // Pastikan model Peminjaman punya: protected $primaryKey = 'id_peminjaman';
            $peminjaman = Peminjaman::findOrFail($id);
            
            // Yang diupdate adalah status_denda, status peminjaman tetap 'selesai/kembali'
            $peminjaman->update(['status_denda' => 'lunas']);

            return back()->with('success', 'Denda berhasil dilunasi.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses denda: ' . $e->getMessage());
        }
    }

    public function cetak(Request $request)
    {
        $laporan = $this->ambilData($request);
        return view('petugas.laporan.cetak', compact('laporan'));
    }

    private function ambilData($request)
    {
        // KUNCI PERBAIKAN: Mengambil status 'kembali' (6 data) dan 'selesai'
        $query = Peminjaman::with(['user', 'alat'])
                 ->whereIn('status', ['kembali', 'selesai', 'lunas']);

        if ($request->filled('tgl_harian')) {
            $query->whereDate('tanggal_kembali', $request->tgl_harian);
        }

        if ($request->filled('tgl_bulanan')) {
            $bulan = date('m', strtotime($request->tgl_bulanan));
            $tahun = date('Y', strtotime($request->tgl_bulanan));
            $query->whereMonth('tanggal_kembali', $bulan)
                  ->whereYear('tanggal_kembali', $tahun);
        }

        return $query->orderByDesc('updated_at')->get();
    }
}
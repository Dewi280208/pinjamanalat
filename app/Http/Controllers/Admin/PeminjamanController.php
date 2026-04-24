<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon; 

class PeminjamanController extends Controller
{
    /**
     * Halaman Index Peminjaman (Utama)
     */
    public function index(Request $request)
    {
        $peminjamans = $this->getFilteredPeminjaman($request);
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    /**
     * Halaman Monitoring (Untuk memantau alat yang sedang dipinjam/selesai)
     */
    public function monitor(Request $request)
    {
        $peminjamans = $this->getFilteredPeminjaman($request);
        return view('admin.peminjaman.monitor', compact('peminjamans'));
    }

    /**
     * Logic Filter Reusable (Bisa dipakai di index maupun monitor)
     */
    private function getFilteredPeminjaman(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat', 'pengembalian']);

        // 1. Fitur Cari (Nama User atau Nama Alat)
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

        // 2. Fitur Filter Harian (Sesuai input: tgl_harian)
        if ($request->filled('tgl_harian')) {
            $query->whereDate('tanggal_pinjam', $request->tgl_harian);
        }

        // 3. Fitur Filter Bulanan (Sesuai input: tgl_bulanan)
        if ($request->filled('tgl_bulanan')) {
            $bulanInput = Carbon::parse($request->tgl_bulanan);
            $query->whereMonth('tanggal_pinjam', $bulanInput->month)
                  ->whereYear('tanggal_pinjam', $bulanInput->year);
        }

        return $query->orderByDesc('updated_at')->get();
    }

    /**
     * Simpan peminjaman baru dari Admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_alat' => 'required|exists:alats,id_alat',
            'jumlah_pinjam' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $alat = Alat::findOrFail($request->id_alat);
        
        if ($alat->stok < $request->jumlah_pinjam) {
            return redirect()->back()->with('error', 'Gagal! Stok ' . $alat->nama_alat . ' tidak mencukupi.');
        }

        Peminjaman::create([
            'id_user' => $request->id_user,
            'id_alat' => $request->id_alat,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'DIPINJAM',
            'denda' => 0
        ]);

        $alat->decrement('stok', $request->jumlah_pinjam);

        return redirect()->back()->with('success', 'Peminjaman berhasil dicatat.');
    }

    /**
     * Konfirmasi Permintaan (Terima / Selesai)
     */
    public function konfirmasi(Request $request, $id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);
        $statusLama = strtoupper($peminjaman->status);
        $aksi = $request->aksi;
        $alat = Alat::find($peminjaman->id_alat);
        $jumlah = $peminjaman->jumlah_pinjam ?? 1;

        if ($aksi == 'terima') {
            if ($statusLama === 'DIPINJAM') return redirect()->back()->with('info', 'Status sudah DIPINJAM.');
            
            if (!$alat || $alat->stok < $jumlah) {
                return redirect()->back()->with('error', 'Gagal! Stok alat tidak mencukupi.');
            }

            $peminjaman->update(['status' => 'DIPINJAM']);
            $alat->decrement('stok', $jumlah); 
            return redirect()->back()->with('success', 'Peminjaman disetujui.');
            
        } elseif ($aksi == 'selesai') {
            if ($statusLama === 'SELESAI') return redirect()->back()->with('info', 'Transaksi sudah selesai.');

            // Hitung Denda (5rb/hari)
            $dendaPerHari = 5000; 
            $totalDenda = 0;
            $tglSekarang = Carbon::now()->startOfDay();
            $tglHarusKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();

            if ($tglSekarang->gt($tglHarusKembali)) {
                $selisihHari = $tglSekarang->diffInDays($tglHarusKembali);
                $totalDenda = $selisihHari * $dendaPerHari;
            }

            // Update Peminjaman
            $peminjaman->update([
                'status' => 'SELESAI',
                'denda' => $totalDenda
            ]);

            // Kembalikan Stok
            if ($alat) $alat->increment('stok', $jumlah);

            // Buat Record Pengembalian
            Pengembalian::updateOrCreate(
                ['id_peminjaman' => $id_peminjaman],
                [
                    'id_user' => $peminjaman->id_user,
                    'tanggal_dikembalikan' => Carbon::now(),
                    'jumlah_kembali' => $jumlah,
                    'denda' => $totalDenda,
                    'status_kondisi' => 'Baik'
                ]
            );

            $msg = $totalDenda > 0 ? " Alat kembali. Denda: Rp" . number_format($totalDenda, 0, ',', '.') : " Alat kembali tepat waktu.";
            return redirect()->back()->with('success', $msg);
        }

        return redirect()->back();
    }

    /**
     * Melunasi Denda
     */
    public function bayarDenda($id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);
        $peminjaman->update(['denda' => 0]);
        Pengembalian::where('id_peminjaman', $id_peminjaman)->update(['denda' => 0]);

        return redirect()->back()->with('success', 'Denda telah dibayar lunas.');
    }

    /**
     * Hapus Data Peminjaman
     */
    public function destroy($id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);
        
        if (strtoupper($peminjaman->status) === 'DIPINJAM') {
            $alat = Alat::find($peminjaman->id_alat);
            if ($alat) $alat->increment('stok', $peminjaman->jumlah_pinjam);
        }

        Pengembalian::where('id_peminjaman', $id_peminjaman)->delete();
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
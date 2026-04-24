<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; 

class PeminjamanController extends Controller
{
    /**
     * Menampilkan riwayat peminjaman milik user yang sedang login
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat.kategori', 'pengembalian'])
                 ->where('id_user', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('alat', function ($aq) use ($search) {
                $aq->where('nama_alat', 'like', "%{$search}%");
            });
        }

        $peminjamans = $query->orderByDesc('updated_at')->get();

        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    /**
     * Fungsi untuk mengajukan peminjaman (Sisi Peminjam)
     */
    public function pinjam(Request $request)
    {
        // PERBAIKAN: Mengubah 'alats' menjadi 'alat' agar sesuai dengan tabel database kamu
        $request->validate([
            'id_alat' => 'required|exists:alat,id_alat',
            'jumlah_pinjam' => 'required|integer|min:1',
            'batas_kembali' => 'required|date|after:today',
        ], [
            'batas_kembali.after' => 'Tanggal kembali harus setelah hari ini.',
            'id_alat.exists' => 'Data alat tidak ditemukan.'
        ]);

        // Ambil data alat berdasarkan ID dari form
        $alat = Alat::findOrFail($request->id_alat);
        
        // Cek ketersediaan stok
        if ($alat->stok < $request->jumlah_pinjam) {
            return redirect()->back()->with('error', 'Stok alat/buku tidak mencukupi!');
        }

        // Buat data peminjaman
        Peminjaman::create([
            'id_user' => Auth::id(),
            'id_alat' => $request->id_alat,
            'tanggal_pinjam' => Carbon::now(),
            'tanggal_kembali' => $request->batas_kembali,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'status' => 'PENDING',
            'denda' => 0
        ]);

        return redirect()->route('peminjam.peminjaman.index')->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    /**
     * FUNGSI KEMBALIKAN (Sisi Peminjam)
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (strtoupper($peminjaman->status) !== 'DIPINJAM') {
            return redirect()->back()->with('error', 'Status peminjaman tidak valid untuk dikembalikan.');
        }

        $peminjaman->update([
            'status' => 'PROSES KEMBALI'
        ]);

        return redirect()->back()->with('success', 'Permintaan pengembalian dikirim. Silahkan serahkan alat ke petugas.');
    }

    /**
     * FUNGSI KONFIRMASI (Sisi Admin/Petugas)
     */
    public function konfirmasi(Request $request, $id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);
        $statusLama = strtoupper($peminjaman->status);
        $aksi = $request->aksi;
        $alat = Alat::find($peminjaman->id_alat);
        $jumlah = $peminjaman->jumlah_pinjam ?? 1;

        if ($aksi == 'terima') {
            if ($statusLama === 'DIPINJAM') {
                return redirect()->back()->with('info', 'Status sudah DIPINJAM.');
            }
            if (!$alat || $alat->stok < $jumlah) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi.');
            }
            $peminjaman->update(['status' => 'DIPINJAM']);
            $alat->decrement('stok', $jumlah); 
            return redirect()->back()->with('success', 'Peminjaman disetujui.');
            
        } elseif ($aksi == 'tolak') {
            $peminjaman->update(['status' => 'DITOLAK']);
            return redirect()->back()->with('info', 'Peminjaman telah ditolak.');

        } elseif ($aksi == 'selesai') {
            if ($statusLama === 'SELESAI') return redirect()->back()->with('info', 'Data sudah selesai.');

            $dendaPerHari = 5000; 
            $totalDenda = 0;
            $hariIni = Carbon::now()->startOfDay();
            $tglHarusKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();

            if ($hariIni->gt($tglHarusKembali)) {
                $selisihHari = $hariIni->diffInDays($tglHarusKembali);
                $totalDenda = $selisihHari * $dendaPerHari;
            }

            $peminjaman->update(['status' => 'SELESAI', 'denda' => $totalDenda]);

            if ($alat) {
                $alat->increment('stok', $jumlah);
            }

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

            return redirect()->back()->with('success', 'Proses selesai.' . ($totalDenda > 0 ? " Denda dicatat sebesar Rp " . number_format($totalDenda) : ""));
        }

        return redirect()->back();
    }

    /**
     * Menghapus data peminjaman
     */
    public function destroy($id_peminjaman)
    {
        $peminjaman = Peminjaman::findOrFail($id_peminjaman);
        
        if (strtoupper($peminjaman->status) === 'DIPINJAM') {
            $alat = Alat::find($peminjaman->id_alat);
            if ($alat) {
                $alat->increment('stok', $peminjaman->jumlah_pinjam ?? 1);
            }
        }

        $peminjaman->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
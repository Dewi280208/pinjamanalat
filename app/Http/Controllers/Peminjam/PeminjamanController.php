<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman; 
use App\Models\Alat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Ambil data peminjaman milik user login, urutkan dari yang terbaru
        $peminjamans = Peminjaman::with(['alat'])
                      ->where('id_user', auth()->id())
                      ->orderBy('created_at', 'desc')
                      ->get();

        // Pastikan view mengarah ke folder yang benar sesuai struktur anda
        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    public function pinjam(Request $request, $id)
    {
        $request->validate([
            'jumlah_pinjam' => 'required|numeric|min:1',
            'tanggal_kembali' => 'required|date|after_or_equal:today', // Tambahan: tidak boleh tanggal kemarin
        ]);

        $alat = Alat::findOrFail($id);

        if ($alat->stok < $request->jumlah_pinjam) {
            return redirect()->back()->with('error', 'Stok alat tidak mencukupi.');
        }

        // Gunakan Create agar lebih ringkas
        Peminjaman::create([
            'id_alat' => $id,
            'id_user' => auth()->id(),
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => Carbon::now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending',
            'denda' => 0 // Inisialisasi denda 0
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }
}
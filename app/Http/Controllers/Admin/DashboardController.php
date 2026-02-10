<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil total stok
        $totalStok = Alat::sum('stok') ?? 0;

        // 2. Samakan nama variabel dengan yang dipanggil di compact
        $tersediaCount = Alat::where('status', 'Tersedia')->count() ?? 0;

        // 3. Samakan juga untuk peminjaman
        $dipinjamCount = Peminjaman::where('status', 'Dipinjam')->count() ?? 0;
        
        // Sekarang namanya sudah sinkron semua
        return view('admin.dashboard', compact('totalStok', 'tersediaCount', 'dipinjamCount'));
    }
}
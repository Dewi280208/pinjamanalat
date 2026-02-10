<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Data statistik
        $totalUsers = User::count();
        $totalAlat = Alat::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();
        
        // Peminjaman aktif
        $peminjamanAktif = Peminjaman::with(['user', 'detail.alat'])
            ->where('status', 'dipinjam')
            ->orderBy('tanggal_pinjam', 'desc')
            ->limit(5)
            ->get();
            
        // Pengembalian terbaru
        $pengembalianTerbaru = Pengembalian::with(['peminjaman.user'])
            ->orderBy('tanggal_kembali', 'desc')
            ->limit(5)
            ->get();
            
        // Log aktivitas
        $logAktivitas = LogAktivitas::with('user')
            ->orderBy('tanggal_aktivitas', 'desc')
            ->limit(10)
            ->get();
            
        // Data untuk chart (contoh)
        $chartData = $this->getChartData();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAlat',
            'totalPeminjaman',
            'totalPengembalian',
            'peminjamanAktif',
            'pengembalianTerbaru',
            'logAktivitas',
            'chartData'
        ));
    }
    
    private function getChartData()
    {
        // Contoh data untuk chart (bulan ini)
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $daysInMonth = Carbon::now()->daysInMonth;
        $data = [];
        
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::create($currentYear, $currentMonth, $i);
            $count = Peminjaman::whereDate('tanggal_pinjam', $date)->count();
            $data[] = [
                'date' => $date->format('d M'),
                'count' => $count
            ];
        }
        
        return $data;
    }
    
    public function users()
    {
        $users = User::where('role', '!=', 'admin')->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    
    public function alat()
    {
        $alat = Alat::with('kategori')->paginate(10);
        return view('admin.alat.index', compact('alat'));
    }
    
    public function peminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }
}
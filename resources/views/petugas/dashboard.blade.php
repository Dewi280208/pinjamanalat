@extends('layouts.admin')

@section('title', 'Dashboard Petugas - Perpustakaan')

@section('content')
<style>
    .header-petugas { margin-bottom: 30px; }
    .page-title-petugas { display: flex; align-items: center; gap: 15px; }
    
    .stats-grid-petugas { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
        gap: 20px; 
    }
    
    .card-custom {
        background: white; 
        padding: 25px; 
        border-radius: 15px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: none;
        transition: transform 0.2s;
    }
    .card-custom:hover { transform: translateY(-5px); }
    
    .welcome-banner-petugas {
        margin-top: 30px; 
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); 
        padding: 30px; 
        border-radius: 15px; 
        color: white; 
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);
    }
    
    .btn-action {
        background: white;
        color: #2980b9;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }

    /* Style untuk notifikasi verifikasi buku */
    .notif-pengajuan {
        background: #fff4e5;
        border-left: 6px solid #e67e22;
        padding: 15px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
</style>

<div class="header-petugas">
    <div class="page-title-petugas">
        <i class="fas fa-book-reader" style="font-size: 2rem; color: #3498db;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem; font-weight: bold;">Panel Sirkulasi</h1>
            <p style="margin: 0; color: #7f8c8d;">Manajemen peminjaman dan pengembalian buku hari ini</p>
        </div>
    </div>
</div>

{{-- --- BOX NOTIFIKASI VERIFIKASI --- --}}
@if(isset($pendingCount) && $pendingCount > 0)
<div class="notif-pengajuan">
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="background: #e67e22; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-edit"></i>
        </div>
        <div>
            <h4 style="margin: 0; font-size: 1rem; color: #a35200;">Verifikasi Booking Buku!</h4>
            <p style="margin: 0; font-size: 0.85rem; color: #a35200;">Ada <strong>{{ $pendingCount }}</strong> permintaan peminjaman yang perlu divalidasi.</p>
        </div>
    </div>
    <a href="{{ route('petugas.peminjaman.index') }}" style="background: #e67e22; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: bold;">
        Proses Sekarang <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
    </a>
</div>
@endif
{{-- ----------------------------------------- --}}

<div class="stats-grid-petugas">
    {{-- Permintaan Baru --}}
    <div class="card-custom" style="border-left: 5px solid #e67e22;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">BOOKING PENDING</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $pendingCount ?? 0 }}</p>
            </div>
            <i class="fas fa-bookmark" style="font-size: 2rem; color: rgba(230, 126, 34, 0.2);"></i>
        </div>
    </div>

    {{-- Sedang Dibaca/Dipinjam --}}
    <div class="card-custom" style="border-left: 5px solid #3498db;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">BUKU DIPINJAM</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $activeLoanCount ?? 0 }}</p>
            </div>
            <i class="fas fa-book" style="font-size: 2rem; color: rgba(52, 152, 219, 0.2);"></i>
        </div>
    </div>

    {{-- Keterlambatan/Denda --}}
    <div class="card-custom" style="border-left: 5px solid #e74c3c;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">TOTAL TERLAMBAT</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $waitingReturnCount ?? 0 }}</p>
            </div>
            <i class="fas fa-history" style="font-size: 2rem; color: rgba(231, 76, 60, 0.2);"></i>
        </div>
    </div>
</div>

<div class="welcome-banner-petugas">
    <h2 style="margin: 0;">Selamat Bertugas, {{ Auth::user()->username }}! 📖</h2>
    <p style="margin: 10px 0 0 0; opacity: 0.9;">Berikan layanan terbaik untuk pengunjung perpustakaan dan pastikan koleksi buku tetap terjaga.</p>
</div>
@endsection
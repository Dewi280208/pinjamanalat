@extends('layouts.admin')

@section('title', 'Dashboard Petugas - Peminjaman Alat')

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
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
        padding: 30px; 
        border-radius: 15px; 
        color: white; 
        box-shadow: 0 10px 20px rgba(56, 239, 125, 0.2);
    }
    
    .btn-action {
        background: white;
        color: #11998e;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }

    /* Style tambahan untuk notifikasi pengajuan */
    .notif-pengajuan {
        background: #fff9e6;
        border-left: 6px solid #f39c12;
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
        <i class="fas fa-user-shield" style="font-size: 2rem; color: #11998e;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem; font-weight: bold;">Panel Petugas</h1>
            <p style="margin: 0; color: #7f8c8d;">Kelola peminjaman dan pengembalian alat hari ini</p>
        </div>
    </div>
</div>

{{-- --- BOX NOTIFIKASI PENGALAMAN PETUGAS --- --}}
@if(isset($pendingCount) && $pendingCount > 0)
<div class="notif-pengajuan">
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="background: #f39c12; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-file-signature"></i>
        </div>
        <div>
            <h4 style="margin: 0; font-size: 1rem; color: #856404;">Butuh Verifikasi!</h4>
            <p style="margin: 0; font-size: 0.85rem; color: #856404;">Ada <strong>{{ $pendingCount }}</strong> permintaan pinjaman menunggu Anda setujui.</p>
        </div>
    </div>
    <a href="/peminjaman" style="background: #f39c12; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: bold;">
        Buka Verifikasi <i class="fas fa-chevron-right" style="margin-left: 5px;"></i>
    </a>
</div>
@endif
{{-- ----------------------------------------- --}}

<div class="stats-grid-petugas">
    <div class="card-custom" style="border-left: 5px solid #f39c12;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">PERMINTAAN PENDING</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $pendingCount ?? 0 }}</p>
            </div>
            <i class="fas fa-clock" style="font-size: 2rem; color: rgba(243, 156, 18, 0.2);"></i>
        </div>
    </div>

    <div class="card-custom" style="border-left: 5px solid #11998e;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">SEDANG DIPINJAM</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $activeLoanCount ?? 0 }}</p>
            </div>
            <i class="fas fa-tools" style="font-size: 2rem; color: rgba(17, 153, 142, 0.2);"></i>
        </div>
    </div>
 <div class="card-custom" style="border-left: 5px solid #db3737;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px; font-weight: bold;">DENDA</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $waitingReturnCount ?? 0 }}</p>
            </div>
            <i class="fas fa-undo" style="font-size: 2rem; color: rgba(155, 89, 182, 0.2);"></i>
        </div>
    </div>
</div>

<div class="welcome-banner-petugas">
    <h2 style="margin: 0;">Semangat Kerja, {{ Auth::user()->username }}! 🚀</h2>
    <p style="margin: 10px 0 0 0; opacity: 0.9;">Pantau terus permintaan pinjaman dari siswa dan pastikan alat kembali tepat waktu.</p>
    <a href="/peminjaman" class="btn-action shadow-sm">Verifikasi Peminjaman</a>
</div>
@endsection
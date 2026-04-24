@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold text-dark">Dashboard Peminjam</h4>
        <p class="text-muted small">Selamat datang kembali! Berikut ringkasan aktivitas peminjaman Anda hari ini.</p>
    </div>
    {{-- TEMPATKAN DI ATAS ROW G-3 --}}
    @php
        $totalDendaUser = \App\Models\Peminjaman::where('id_user', Auth::id())->sum('denda') ?? 0;
    @endphp

    {{-- Notifikasi ini akan muncul permanen untuk Anda cek tampilannya --}}
    <a href="{{ route('peminjam.peminjaman.index') }}" class="text-decoration-none">
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center mb-4" style="border-radius: 12px; border-left: 5px solid #dc3545 !important;">
            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; flex-shrink: 0;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <h6 class="mb-1 fw-bold text-danger">Informasi Tagihan Denda</h6>
                <p class="mb-0 small text-dark">
                    Total denda Anda saat ini: <span class="fw-bold text-danger">Rp {{ number_format($totalDendaUser, 0, ',', '.') }}</span>. 
                    <span class="text-primary fw-bold text-decoration-underline">Klik untuk cek detail di Pinjaman Saya.</span>
                </p>
            </div>
            <i class="fas fa-chevron-right ms-auto text-muted"></i>
        </div>
    </a>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('peminjam.alat.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm border-start border-primary border-4 py-2" style="border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1" style="font-size: 0.75rem;">Alat Tersedia</div>
                                <div class="h3 mb-0 fw-bold text-gray-800">{{ $totalAlat ?? 0 }}</div>
                            </div>
                            <div class="bg-light p-3 rounded-circle">
                                <i class="fas fa-boxes text-primary fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            {{-- PERBAIKAN DI SINI: route peminjaman.index --}}
            <a href="{{ route('peminjam.peminjaman.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm border-start border-success border-4 py-2" style="border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-xs fw-bold text-success text-uppercase mb-1" style="font-size: 0.75rem;">Pinjaman Aktif</div>
                                <div class="h3 mb-0 fw-bold text-gray-800">{{ $pinjamanAktif ?? 0 }}</div>
                            </div>
                            <div class="bg-light p-3 rounded-circle">
                                <i class="fas fa-hand-holding text-success fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            {{-- PERBAIKAN DI SINI: route peminjaman.index --}}
            <a href="{{ route('peminjam.peminjaman.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm border-start border-warning border-4 py-2" style="border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1" style="font-size: 0.75rem;">Menunggu Validasi</div>
                                <div class="h3 mb-0 fw-bold text-gray-800">{{ $menungguValidasi ?? 0 }}</div>
                            </div>
                            <div class="bg-light p-3 rounded-circle">
                                <i class="fas fa-hourglass-half text-warning fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card bg-primary text-white border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
        <div class="card-body p-5 position-relative">
            <div class="row align-items-center">
                <div class="col-md-8 position-relative" style="z-index: 2;">
                    <h2 class="fw-bold mb-3">Halo, {{ Auth::user()->username }}! 👋</h2>
                    <p class="lead mb-4 opacity-75">Butuh alat praktik untuk tugas atau kegiatan belajar di sekolah? Yuk, cek daftar alat laboratorium yang tersedia dan ajukan peminjamanmu di sini.</p>
                    <a href="{{ route('peminjam.alat.index') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-search me-2"></i> Cari Alat Praktik
                    </a>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="fas fa-graduation-cap" style="font-size: 150px; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection
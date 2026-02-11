@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold text-dark">Dashboard Peminjam</h4>
        <p class="text-muted small">Selamat datang kembali! Berikut ringkasan aktivitas peminjaman Anda hari ini.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-primary border-4 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1" style="font-size: 0.75rem;">Alat Tersedia</div>
                            <div class="h3 mb-0 fw-bold text-gray-800">0</div>
                        </div>
                        <div class="bg-light p-3 rounded-circle">
                            <i class="fas fa-boxes text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs fw-bold text-success text-uppercase mb-1" style="font-size: 0.75rem;">Pinjaman Aktif</div>
                            <div class="h3 mb-0 fw-bold text-gray-800">0</div>
                        </div>
                        <div class="bg-light p-3 rounded-circle">
                            <i class="fas fa-hand-holding text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-warning border-4 py-2" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1" style="font-size: 0.75rem;">Menunggu Validasi</div>
                            <div class="h3 mb-0 fw-bold text-gray-800">0</div>
                        </div>
                        <div class="bg-light p-3 rounded-circle">
                            <i class="fas fa-hourglass-half text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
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
@endsection
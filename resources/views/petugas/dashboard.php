@extends('layouts.admin')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container-fluid py-4">
    <div class="p-4 rounded-4 shadow-sm text-white mb-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
        <h2 class="fw-bold">Selamat Datang di Panel Petugas! 🚀</h2>
        <p class="mb-0">Kelola data peminjaman dengan cepat di sini.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4" style="background: white;">
                <small class="text-muted fw-bold d-block mb-1">PERMINTAAN PENDING</small>
                <h2 class="fw-bold text-dark">{{ $pendingCount ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
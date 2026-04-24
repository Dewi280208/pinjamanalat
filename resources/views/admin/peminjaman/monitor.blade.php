@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <h2 class="mt-2 fw-bold">PENGEMBALIAN</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pengembalian</li>
        </ol>
    </nav>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter & Search Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.monitor') }}" method="GET" class="row g-3 align-items-end">
                {{-- Input Pencarian --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Cari Peminjam/Buku</label>
                    <div class="input-group mt-1">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari Peminjam/Buku" value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filter Harian --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Harian</label>
                    <input type="date" name="tgl_harian" class="form-control mt-1" 
                           value="{{ request('tgl_harian') }}" 
                           max="{{ date('Y-m-d') }}">
                </div>

                {{-- Filter Bulanan --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Bulanan</label>
                    <input type="month" name="tgl_bulanan" class="form-control mt-1" 
                           value="{{ request('tgl_bulanan') }}" 
                           max="{{ date('Y-m') }}">
                </div>

                {{-- Tombol Aksi --}}
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.peminjaman.monitor') }}" class="btn btn-secondary flex-fill text-white">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Monitoring --}}
    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-desktop me-1"></i> Kontrol Status Buku</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th class="text-start">Peminjam</th>
                            <th class="text-start">Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                        @php 
                            $st = strtolower($p->status); 
                            $nilaiDenda = $p->pengembalian->denda ?? $p->denda ?? 0;
                            
                            // PERBAIKAN LOGIKA: 'proses kembali' tidak dianggap telat
                            $isLate = !in_array($st, ['selesai', 'kembali', 'ditolak', 'proses kembali']) && 
                                      Carbon::parse($p->batas_kembali)->startOfDay()->isPast();
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">
                                <strong>{{ $p->user->username ?? 'User' }}</strong><br>
                                <small class="text-muted">{{ $p->user->email ?? '' }}</small>
                            </td>
                            <td class="text-start">
                                <span class="badge bg-info text-dark">{{ $p->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                <br><small class="text-muted">Jml: {{ $p->jumlah_pinjam }}</small>
                            </td>
                            <td>{{ Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="{{ $isLate ? 'text-danger fw-bold' : 'text-primary fw-bold' }}">
                                {{ Carbon::parse($p->batas_kembali)->format('d/m/Y') }}
                                @if($isLate) <br><small class="badge bg-danger">Terlambat</small> @endif
                            </td>
                            <td>
                                @php
                                    $badge = match($st) {
                                        'dipinjam' => 'bg-primary',
                                        'proses kembali' => 'bg-warning text-dark',
                                        'selesai', 'kembali' => 'bg-success',
                                        'ditolak' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge rounded-pill {{ $badge }} text-uppercase">{{ $p->status }}</span>
                            </td>
                            <td>
                                @if($nilaiDenda > 0)
                                    <span class="text-danger fw-bold">Rp{{ number_format($nilaiDenda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-success small">Rp0</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    @if($st == 'proses kembali')
                                        <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="selesai"> 
                                            <button type="submit" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Konfirmasi alat sudah diterima?')">
                                                <i class="fas fa-check text-white"></i> Terima
                                            </button>
                                        </form>
                                    @elseif(in_array($st, ['selesai', 'kembali']))
                                        <span class="text-success fw-bold small"><i class="fas fa-check-double"></i> Selesai</span>
                                    @else
                                        <span class="text-muted small">Aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-5 text-muted">
                                <i class="fas fa-search fa-3x mb-3 d-block"></i>
                                Data tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
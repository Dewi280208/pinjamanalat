@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4 fw-bold">Data Peminjaman</h2>
    
    {{-- Notifikasi --}}
    @if(session('success')) 
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }} 
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div> 
    @endif
    @if(session('error')) 
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }} 
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div> 
    @endif

    {{-- Filter & Search Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="row g-3 align-items-end">
                {{-- Cari Teks --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Cari Data</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari peminjam/buku" value="{{ request('search') }}">
                </div>

                {{-- Filter Harian --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Harian</label>
                    <input type="date" name="tgl_harian" class="form-control" 
                           value="{{ request('tgl_harian') }}" 
                           max="{{ date('Y-m-d') }}">
                </div>

                {{-- Filter Bulanan --}}
                <div class="col-md-3">
                    <label class="small fw-bold">Filter Bulanan</label>
                    <input type="month" name="tgl_bulanan" class="form-control" 
                           value="{{ request('tgl_bulanan') }}" 
                           max="{{ date('Y-m') }}">
                </div>

                {{-- Tombol Aksi --}}
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filter Data
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th class="text-start">Peminjam</th>
                            <th class="text-start">Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $key => $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start fw-bold">{{ $p->user->username ?? 'User' }}</td>
                            <td class="text-start">
                                <span class="badge bg-info text-dark">{{ $p->alat->nama_alat }}</span>
                            </td>
                            <td class="fw-bold">{{ $p->jumlah_pinjam ?? 1 }}</td>
                            <td>{{ Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                            <td class="text-primary fw-bold">
                                {{ $p->tanggal_kembali ? Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}
                            </td>
                            <td>
                                @php
                                    $st = strtolower($p->status);
                                    $badge = ($st == 'pending') ? 'bg-warning text-dark' : (($st == 'dipinjam') ? 'bg-primary' : (($st == 'ditolak') ? 'bg-danger' : 'bg-success'));
                                @endphp
                                <span class="badge rounded-pill {{ $badge }} text-uppercase">{{ $p->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Aksi jika status PENDING --}}
                                    @if($st == 'pending')
                                        <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="terima">
                                            <button type="submit" class="btn btn-sm btn-success" title="Setujui"><i class="fas fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak"><i class="fas fa-times"></i></button>
                                        </form>
                                    @endif

                                    {{-- Aksi jika status DIPINJAM --}}
                                    @if($st == 'dipinjam')
                                        <form action="{{ route('admin.peminjaman.konfirmasi', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="selesai">
                                            <button type="submit" class="btn btn-sm btn-primary" title="Selesai/Kembali">Selesai</button>
                                        </form>
                                    @endif

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.peminjaman.edit', $p->id_peminjaman) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                    
                                    {{-- HAPUS --}}
                                    <form action="{{ route('admin.peminjaman.destroy', $p->id_peminjaman) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-5 text-muted">Data peminjaman tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
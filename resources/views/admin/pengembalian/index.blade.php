@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <h2 class="mt-4 fw-bold">Data Pengembalian</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pengembalian</li>
        </ol>

        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-xl-3">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-undo-alt me-2 text-primary"></i>Riwayat Pengembalian
                        </h5>
                    </div>
                {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="small fw-bold">Filter Harian</label>
                    <input type="date" name="tgl_harian" class="form-control" 
                           value="{{ request('tgl_harian') }}" 
                           max="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold">Filter Bulanan</label>
                    <input type="month" name="tgl_bulanan" class="form-control" 
                           value="{{ request('tgl_bulanan') }}" 
                           max="{{ date('Y-m') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filter Data
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>


            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-secondary text-center">
                                <th class="border-0">No</th>
                                <th class="border-0 text-start">Peminjam</th>
                                <th class="border-0 text-start">Judul Buku</th>
                                <th class="border-0">Kategori</th>
                                <th class="border-0">Jumlah</th>
                                <th class="border-0">Tgl Pinjam</th>
                                <th class="border-0">Tgl Kembali</th>
                                <th class="border-0">Terlambat</th>
                                <th class="border-0">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($pengembalian as $index => $p)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start fw-bold">
                                    {{ $p->peminjaman->user->username ?? 'User' }}
                                </td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark">{{ $p->peminjaman->alat->nama_alat ?? '-' }}</span>
                                </td>
                                <td>{{ $p->peminjaman->alat->kategori->nama_kategori ?? 'Umum' }}</td>
                                <td class="fw-bold">{{ $p->peminjaman->jumlah_pinjam }}</td>
                                <td>
                                    {{ $p->peminjaman->tanggal_pinjam ? Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span class="text-success fw-bold">
                                        {{ $p->tanggal_dikembalikan ? Carbon::parse($p->tanggal_dikembalikan)->format('d/m/Y') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $tglKembali = Carbon::parse($p->peminjaman->tanggal_kembali);
                                        $tglDikembalikan = Carbon::parse($p->tanggal_dikembalikan);
                                        $selisih = $tglDikembalikan->diffInDays($tglKembali, false);
                                    @endphp

                                    @if($selisih < 0)
                                        <span class="badge bg-danger">{{ abs($selisih) }} Hari</span>
                                    @else
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="text-primary fw-bold">
                                    Rp {{ number_format(max(0, $p->denda), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25"></i>
                                    <p>Tidak ada data pengembalian untuk filter ini.</p>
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
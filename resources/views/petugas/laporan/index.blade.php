@extends('layouts.admin')

@section('content')
@php
    // Menentukan prefix route secara dinamis berdasarkan role user
    $routePrefix = auth()->user()->role == 'admin' ? 'admin' : 'petugas';
@endphp

<div class="container-fluid py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">LAPORAN PEMINJAMAN BUKU</h2>
        <p class="text-muted">Rekapitulasi transaksi sirkulasi buku (Selesai/Kembali).</p>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route($routePrefix . '.laporan.index') }}" method="GET" class="row g-3 align-items-end">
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
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route($routePrefix . '.laporan.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center mb-5">
        {{-- Link Cetak --}}
        <a href="{{ route($routePrefix . '.laporan.cetak', request()->query()) }}" class="btn btn-danger shadow-sm">
            <i class="fas fa-file-pdf me-2"></i> Cetak Laporan PDF
        </a>
    </div>

    {{-- Statistik Cards --}}
    <div class="row mb-4 justify-content-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <small class="text-muted text-uppercase fw-bold">Total Transaksi</small>
                <h3 class="mb-0 fw-bold">{{ $laporan->count() }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center p-3 bg-primary text-white">
                <small class="text-white-50 text-uppercase fw-bold">Pendapatan Denda</small>
                <h3 class="mb-0 fw-bold">Rp{{ number_format(abs($totalDenda), 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center px-3" width="70">No</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th class="text-center">Tgl Kembali</th>
                        <th class="text-center">Denda</th>
                        <th class="text-center">Status Denda</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $row)
                        @php $nominalDenda = abs($row->denda ?? 0); @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $row->user->username ?? $row->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $row->user->email ?? '' }}</small>
                            </td>
                            <td>
                                <i class="fas fa-book-open small text-muted me-1"></i>
                                {{ $row->alat->nama_alat ?? '-' }} {{-- Tetap pakai ->alat karena nama kolom/relasi di database kamu adalah 'alat' --}}
                            </td>
                            <td class="text-center text-muted">
                                {{ $row->tanggal_kembali ? date('d/m/Y', strtotime($row->tanggal_kembali)) : $row->updated_at->format('d/m/Y') }}
                            </td>
                            <td class="text-center fw-bold {{ $nominalDenda > 0 ? 'text-danger' : 'text-success' }}">
                                Rp{{ number_format($nominalDenda, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($nominalDenda > 0)
                                    @if($row->status_denda == 'lunas')
                                        <span class="badge rounded-pill bg-success px-3">Lunas</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger px-3">Wajib Bayar</span>
                                    @endif
                                @else
                                    <span class="badge rounded-pill bg-light text-dark border px-3">Tanpa Denda</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($nominalDenda > 0 && $row->status_denda != 'lunas')
                                    <form action="{{ route($routePrefix . '.laporan.bayar', $row->id_peminjaman) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm px-3 shadow-sm" 
                                                onclick="return confirm('Konfirmasi pelunasan denda anggota ini?')">
                                            <i class="fas fa-coins me-1"></i> Lunasi
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-light btn-sm px-3 border" disabled>
                                        <i class="fas fa-check-circle text-success me-1"></i> Selesai
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-folder-open fa-2x text-muted mb-3 d-block"></i>
                                Belum ada data laporan untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
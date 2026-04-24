@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <h2 class="mt-4 fw-bold">Data Pengembalian Alat</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('petugas.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Riwayat Pengembalian</li>
        </ol>

        {{-- BAGIAN: PANEL VERIFIKASI (Menerima Pengembalian dari Peminjam) --}}
        @if($perlu_diproses->count() > 0)
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-warning py-3">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-bell me-2"></i>Menunggu Verifikasi Pengembalian
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light">
                            <tr class="text-center">
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($perlu_diproses as $item)
                            <tr class="text-center">
                                <td class="text-start">
                                    <strong>{{ $item->user->name ?? 'User Terhapus' }}</strong><br>
                                    <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                                </td>
                                <td class="text-start">{{ $item->alat->nama_alat ?? 'Alat Terhapus' }}</td>
                                <td class="fw-bold">{{ $item->jumlah_pinjam }} Unit</td>
                                <td>{{ Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                                <td>
                                    <form action="{{ route('petugas.pengembalian.store', $item->id_peminjaman) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm fw-bold">
                                            <i class="fas fa-check-circle me-1"></i> Terima & Selesaikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- BAGIAN: RIWAYAT PENGEMBALIAN --}}
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-xl-4">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-history me-2 text-primary"></i>Riwayat Pengembalian
                        </h5>
                    </div>
                    <div class="col-xl-8">
                        <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari peminjam..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="month" class="form-select">
                                    <option value="">-- Semua Bulan --</option>
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                            {{ Carbon::create()->month($m)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="year" class="form-select">
                                    @php $currentYear = date('Y'); @endphp
                                    @for($y = $currentYear; $y >= $currentYear - 3; $y--)
                                        <option value="{{ $y }}" {{ request('year', $currentYear) == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button class="btn btn-primary w-100" type="submit">Filter</button>
                                <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-outline-secondary"><i class="fas fa-sync-alt"></i></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr class="text-secondary text-center">
                                <th class="border-0">No</th>
                                <th class="border-0 text-start">Peminjam</th>
                                <th class="border-0 text-start">Alat/Buku</th>
                                <th class="border-0">Jumlah</th>
                                <th class="border-0">Tgl Pinjam</th>
                                <th class="border-0">Tgl Kembali</th>
                                <th class="border-0">Denda</th>
                                <th class="border-0">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($pengembalian as $index => $p)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start">
                                    <div class="fw-bold text-dark">{{ $p->peminjaman->user->name ?? 'User Terhapus' }}</div>
                                    <small class="text-muted">{{ $p->peminjaman->user->email ?? '-' }}</small>
                                </td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark px-2">
                                        {{ $p->peminjaman->alat->nama_alat ?? 'Alat Terhapus' }}
                                    </span>
                                </td>
                                <td class="fw-bold">{{ $p->jumlah_kembali ?? 0 }} Unit</td>
                                <td>{{ $p->peminjaman->tanggal_pinjam ? Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d M Y') : '-' }}</td>
                                <td>
                                    <span class="text-primary fw-bold">
                                        {{ $p->tanggal_dikembalikan ? Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') : '-' }}
                                    </span>
                                </td>
                                <td class="text-danger fw-bold">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-success py-2 px-3">
                                        <i class="fas fa-check-circle me-1"></i> Selesai
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-5">Belum ada riwayat pengembalian.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
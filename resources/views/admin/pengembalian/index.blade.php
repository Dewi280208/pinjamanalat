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
                    <div class="col-xl-4">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-undo-alt me-2 text-primary"></i>Riwayat Pengembalian Alat
                        </h5>
                    </div>
                    <div class="col-xl-8">
                        <form action="{{ route('admin.pengembalian.index') }}" method="GET" class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari peminjam atau alat..." value="{{ request('search') }}">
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
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="fas fa-filter fa-sm me-1"></i> Filter
                                </button>
                                <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline-secondary" title="Reset">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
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
                                <th class="border-0 text-start">Alat</th>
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
                                    {{ $p->peminjaman->user->username ?? ($p->peminjaman->user->name ?? 'User') }}
                                </td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark">{{ $p->peminjaman->alat->nama_alat ?? '-' }}</span>
                                </td>
                                <td>
                                    {{ $p->peminjaman->alat->kategori->nama_kategori ?? 'Umum' }}
                                </td>
                                <td class="fw-bold">{{ $p->peminjaman->jumlah_pinjam }}</td>
                                <td>
                                    {{ $p->peminjaman->tanggal_pinjam ? Carbon::parse($p->peminjaman->tanggal_pinjam)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    {{ $p->tanggal_dikembalikan ? Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    @if($p->terlambat > 0)
                                        <span class="badge bg-danger text-white">{{ $p->terlambat }} Hari</span>
                                    @else
                                        <span class="badge bg-success text-white">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="text-primary fw-bold">
                                    {{-- Menggunakan denda dari tabel pengembalian dan memastikan tidak minus --}}
                                    Rp {{ number_format(max(0, $p->denda), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-25"></i>
                                    <p>Belum ada data pengembalian yang ditemukan.</p>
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
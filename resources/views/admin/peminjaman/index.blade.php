@php use Carbon\Carbon; @endphp
@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <div class="mb-4">
            <h2 class="mt-4 fw-bold">Data Peminjaman</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Peminjaman</li>
                </ol>
            </nav>
        </div>

        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-list me-2 text-primary"></i>Daftar Riwayat Peminjaman
                        </h5>
                    </div>
                    <div class="col-md-8">
                        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="d-flex gap-2 justify-content-end">
                            <input type="text" name="search" class="form-control" style="width: 250px;"
                                   placeholder="Cari nama atau alat..." value="{{ request('search') }}">
                            
                            <select name="month" class="form-select" style="width: 180px;">
                                <option value="">-- Semua Bulan --</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endforeach
                            </select>

                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary px-3">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                        <tr class="text-secondary text-center">
                            <th width="50">No</th>
                            <th class="text-start">Peminjam</th>
                            <th class="text-start">Alat</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($peminjamans as $key => $p)
                            <tr class="text-center">
                                <td>{{ $key + 1 }}</td>
                                <td class="text-start fw-bold text-primary">
                                    {{ $p->user->username ?? $p->user->name }}
                                </td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark">{{ $p->alat->nama_alat }}</span>
                                </td>
                                <td>{{ $p->alat->kategori->nama_kategori ?? 'Umum' }}</td>
                                <td class="fw-bold">{{ $p->jumlah_pinjam }}</td>
                                <td>{{ Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                                <td>
                                    {{ $p->tanggal_kembali ? Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    @php
                                        $status = strtolower($p->status);
                                        $badge = 'bg-secondary';
                                        if($status == 'pending') $badge = 'bg-warning text-dark';
                                        elseif($status == 'dipinjam') $badge = 'bg-primary';
                                        elseif(in_array($status, ['selesai', 'kembali', 'lunas'])) $badge = 'bg-success';
                                        elseif($status == 'ditolak') $badge = 'bg-danger';
                                    @endphp
                                    <span class="badge rounded-pill {{ $badge }} text-uppercase">
                                        {{ $p->status == 'pending' ? 'Menunggu' : $p->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        {{-- Link Edit Mengarah ke Route Admin --}}
                                        <a href="{{ route('admin.peminjaman.edit', $p->id_peminjaman) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- Form Hapus Mengarah ke Route Admin --}}
                                        <form action="{{ route('admin.peminjaman.destroy', $p->id_peminjaman) }}" method="POST" onsubmit="return confirm('Hapus data riwayat ini?')">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                    <p>Data peminjaman tidak ditemukan.</p>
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
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    {{-- Header Page --}}
    <div class="mb-4">
        <h3 class="fw-bold m-0 text-dark">Data Peminjaman</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('petugas.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><i class="fas fa-list-ul me-2 text-primary"></i> Daftar Riwayat Peminjaman</h5>
            
            {{-- Filter Gabungan: Search + Bulan + Tahun --}}
            <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="d-flex gap-2 align-items-center">
                
                {{-- Cari Nama/Alat --}}
                <input type="text" name="search" class="form-control" style="width: 220px;" 
                       placeholder="Cari peminjam atau alat..." value="{{ request('search') }}">
                
                {{-- Filter Bulan --}}
                <select name="month" class="form-select" style="width: 150px;">
                    <option value="">-- Semua Bulan --</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>

                {{-- Filter Tahun --}}
                <select name="year" class="form-select" style="width: 120px;">
                    <option value="">-- Tahun --</option>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-outline-secondary px-3" title="Reset">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Kategori</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($peminjamans as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $p->user->username }}</td>
                        <td>
                            <span class="badge bg-info text-dark" style="font-size: 0.85rem;">{{ $p->alat->nama_alat }}</span>
                        </td>
                        <td>{{ $p->alat->kategori->nama_kategori ?? '-' }}</td>
                        <td class="text-center">{{ $p->jumlah_pinjam ?? 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}</td>
                        <td class="text-center">
                            @php
                                $st = strtolower($p->status);
                                $badge = 'bg-secondary';
                                if($st == 'pending') $badge = 'bg-warning text-dark';
                                elseif($st == 'dipinjam') $badge = 'bg-primary';
                                elseif(in_array($st, ['kembali', 'selesai', 'lunas'])) $badge = 'bg-success';
                                elseif($st == 'ditolak') $badge = 'bg-danger';
                            @endphp
                            <span class="badge {{ $badge }} text-uppercase">{{ $p->status }}</span>
                        </td>
                        <td class="text-center">
                            @if(strtolower($p->status) == 'pending')
                                <div class="d-flex justify-content-center gap-1">
                                    <form action="{{ route('petugas.peminjaman.setujui', $p->id_peminjaman) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.tolak', $p->id_peminjaman) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted small">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Data peminjaman tidak ditemukan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
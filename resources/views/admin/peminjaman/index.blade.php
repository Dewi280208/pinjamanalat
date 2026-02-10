@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="mt-4 fw-bold">Data Peminjaman</h2>
    </div>
    
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Peminjaman</li>
    </ol>

    <div class="card shadow border-0 mb-4">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-list me-2 text-primary"></i>Daftar Riwayat Peminjaman
                    </h5>
                </div>
                <div class="col-md-4">
                    <form action="#" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0 small" 
                                placeholder="Cari nama atau alat..." aria-label="Search" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr class="text-secondary">
                            <th class="border-0">No</th>
                            <th class="border-0">Peminjam</th>
                            <th class="border-0">Alat</th>
                            <th class="border-0 text-center">Tgl Pinjam</th>
                            <th class="border-0 text-center">Tgl Kembali</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Data akan di-looping di sini --}}
                        @forelse($peminjamans ?? [] as $key => $p)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $p->user->username }}</td>
                            <td><span class="badge bg-info text-dark">{{ $p->alat->nama_alat }}</span></td>
                            <td class="text-center">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="text-center">{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-' }}</td>
                            <td class="text-center">
                                @if($p->status == 'Dipinjam')
                                    <span class="badge rounded-pill bg-warning text-dark">Sedang Dipinjam</span>
                                @else
                                    <span class="badge rounded-pill bg-success text-white">Selesai</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <p class="mt-3">Belum ada data peminjaman yang ditemukan.</p>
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
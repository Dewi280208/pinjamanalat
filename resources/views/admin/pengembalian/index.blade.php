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
                <div class="col">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-undo-alt me-2 text-primary"></i>Riwayat Pengembalian Alat
                    </h5>
                </div>
                <div class="col-md-4">
                    <form action="#" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0 small" 
                                placeholder="Cari peminjam atau alat..." value="{{ request('search') }}">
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
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr class="text-secondary text-center">
                            <th class="border-0">No</th>
                            <th class="border-0 text-start">Peminjam</th>
                            <th class="border-0 text-start">Alat</th>
                            <th class="border-0">Tgl peminjaman</th>
                            <th class="border-0">Tgl Dikembalikan</th>
                            <th class="border-0">Terlambat</th>
                            <th class="border-0">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalian as $index => $p)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start fw-bold">{{ $p->peminjaman->user->username }}</td>
                                <td class="text-start">
                                    <span class="badge bg-info text-dark">{{ $p->peminjaman->alat->nama_alat }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') }}</td>
                                <td>
                                    @if($p->terlambat > 0)
                                        <span class="badge bg-danger text-white">{{ $p->terlambat }} Hari</span>
                                    @else
                                        <span class="badge bg-success text-white">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="text-primary fw-bold">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-primary">Tersedia</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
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
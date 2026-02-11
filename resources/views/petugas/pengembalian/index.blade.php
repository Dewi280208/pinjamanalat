@extends('layouts.admin')

@section('content')
<div class="card shadow border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Proses Pengembalian Alat</h3>
        <form action="{{ route('petugas.pengembalian.monitor') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari peminjam..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>tgl peminjaman</th>
                <th>tgl dikembalikan</th>
                <th>Terlambat</th>
                <th>Denda</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamans as $p)
            <tr>
                <td>{{ $p->user->username }}</td>
                <td>{{ $p->alat->nama_alat }}</td>
                <td>{{ $p->tgl_pinjam }}</td>
                <td><span class="badge bg-primary">SEDANG DIPINJAM</span></td>
                <td class="text-center">
                    <form action="{{ route('petugas.peminjaman.kembalikan', $p->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-info text-white">
                            <i class="fas fa-undo me-1"></i> Konfirmasi Kembali
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">Tidak Ada Data Pengembalian.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
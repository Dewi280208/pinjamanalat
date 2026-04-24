@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 pb-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h2 class="fw-bold text-dark"><i class="fas fa-book-reader me-2 text-primary"></i>Manajemen Koleksi Buku</h2>
            <p class="text-muted small">Kelola data buku, stok eksemplar, dan kategori perpustakaan.</p>
        </div>
        
        {{-- Pencarian & Filter --}}
        <form action="{{ route('admin.alat.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <div class="input-group" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari Judul Buku..." value="{{ request('search') }}">
            </div>

            <select name="id_kategori" class="form-select" style="width: 200px;">
                <option value="">Semua Rak/Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}" {{ (string)request('id_kategori') === (string)$kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary px-3">Filter</button>
            <a href="{{ route('admin.alat.index') }}" class="btn btn-light border">Reset</a>
        </form>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Action Button --}}
    <div class="mb-4">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-primary px-4 rounded-3 shadow-sm">
            <i class="fas fa-plus me-1"></i> Registrasi Buku Baru
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small text-uppercase">Sampul</th>
                            <th class="py-3 text-secondary small text-uppercase">Nama Buku</th>
                            <th class="py-3 text-secondary small text-uppercase">Kategori</th>
                            <th class="py-3 text-secondary small text-uppercase text-center">Stok Tersedia</th>
                            <th class="py-3 text-secondary small text-uppercase">Status Rak</th>
                            <th class="py-3 text-secondary small text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alat as $item)
                        <tr>
                            <td class="ps-4">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         class="rounded-2 shadow-sm border" 
                                         style="width: 45px; height: 60px; object-fit: cover;"
                                         onclick="window.open(this.src, '_blank')">
                                @else
                                    <div class="bg-light rounded-2 d-flex align-items-center justify-content-center border" style="width: 45px; height: 60px;">
                                        <i class="fas fa-book text-secondary opacity-50"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $item->nama_alat }}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">ID: <span class="badge bg-light text-dark fw-normal border-0 p-0">{{ $item->id_alat }}</span></div>
                            </td>
                            <td>
                                <span class="text-dark small"><i class="fas fa-tag me-1 text-muted"></i> {{ $item->kategori->nama_kategori ?? 'Uncategorized' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold">{{ $item->stok }}</span> <span class="text-muted small">Eks.</span>
                            </td>
                            <td>
                                @if($item->stok > 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 rounded-pill">Ready di Rak</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 rounded-pill">Kosong (Dipinjam)</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-outline-warning border-0" title="Edit Buku">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.alat.destroy', $item->id_alat) }}" method="POST" 
                                          onsubmit="return confirm('Hapus buku dari database?')" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus Buku">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-book-open fa-3x text-light mb-3 d-block"></i>
                                <span class="text-muted">Belum ada koleksi buku yang terdaftar.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $alat->links() }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    {{-- Header & Search Bar (Sesuai Referensi Gambar Lo) --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h2 class="fw-bold text-dark">Daftar Alat</h2>
            <p class="text-muted small">Kelola daftar inventaris alat tools secara real-time</p>
        </div>
        
        {{-- Form Pencarian Pojok Kanan Atas --}}
        <form action="{{ route('admin.alat.index') }}" method="GET" class="d-flex gap-0">
            <input type="text" name="search" class="form-control" placeholder="Cari alat..." 
                   value="{{ request('search') }}" style="width: 250px; border-radius: 5px 0 0 5px;">
            <button type="submit" class="btn btn-primary" style="border-radius: 0 5px 5px 0;">Cari</button>
        </form>
    </div>

    {{-- Tombol Tambah --}}
    <div class="mb-4">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-success px-4 rounded-pill shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Tambah Alat
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small text-uppercase">Gambar</th>
                            <th class="py-3 text-secondary small text-uppercase">Nama Alat</th>
                            <th class="py-3 text-secondary small text-uppercase">Kategori</th>
                            <th class="py-3 text-secondary small text-uppercase">Stok</th>
                            <th class="py-3 text-secondary small text-uppercase">Status</th>
                            <th class="py-3 text-secondary small text-uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alat as $item)
                        <tr>
                            <td class="ps-4">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         class="rounded-3 shadow-sm" 
                                         style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                         onclick="window.open(this.src, '_blank')">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted small"></i>
                                    </div>
                                @endif
                            </td>
                            <td><span class="fw-bold text-dark">{{ $item->nama_alat }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span></td>
                            <td><span class="text-muted small">{{ $item->stok }} Unit</span></td>
                            <td>
                                @if($item->stok > 0)
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3" style="background: #e3f9eb;">Tersedia</span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3" style="background: #fdf2f2;">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="fas fa-edit small"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.alat.destroy', $item->id_alat) }}" method="POST" onsubmit="return confirm('Hapus data alat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash small"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-2x mb-3 opacity-25"></i>
                                <p>Alat tidak ditemukan atau belum ada data.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination (Supaya rapi kalau data banyak) --}}
    <div class="mt-3">
        {{ $alat->links() }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 pb-4">
    {{-- Header & Search Bar --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h2 class="fw-bold text-dark">Daftar Alat</h2>
            <p class="text-muted small">Kelola daftar inventaris alat tools secara real-time</p>
        </div>
        
        {{-- Form Pencarian + Filter Kategori --}}
        <form action="{{ route('admin.alat.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <input type="text" name="search" class="form-control" placeholder="Cari alat..."
                   value="{{ request('search') }}" style="width: 230px;">

            <select name="id_kategori" class="form-select" style="width: 220px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}" {{ (string)request('id_kategori') === (string)$kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.alat.index') }}" class="btn btn-outline-secondary">Reset</a>
        </form>
    </div>

    {{-- Notifikasi Error/Success (Penting agar pesan gagal hapus muncul) --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    {{-- Tombol Tambah --}}
    <div class="mb-4">
        <a href="{{ route('admin.alat.create') }}" class="btn btn-success px-4 rounded-pill shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Tambah Alat
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive" style="overflow-x: visible;"> {{-- Fix agar dropdown/popover tidak terpotong --}}
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small text-uppercase" style="width: 100px;">Gambar</th>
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
                                         class="rounded-3 shadow-sm border" 
                                         style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                         onclick="window.open(this.src, '_blank')">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted small"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->nama_alat }}</div>
                                <div class="text-muted small">ID: {{ $item->id_alat }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border fw-normal px-2">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span></td>
                            <td><span class="text-muted small">{{ $item->stok }} Unit</span></td>
                            <td>
                                @if($item->stok > 0)
                                    <span class="badge rounded-pill px-3" style="background: #e3f9eb; color: #28a745; border: 1px solid #c3e6cb;">Tersedia</span>
                                @else
                                    <span class="badge rounded-pill px-3" style="background: #fdf2f2; color: #dc3545; border: 1px solid #f5c6cb;">Habis</span>
                                @endif
                            </td>
                            <td>
                                {{-- Aksi dengan z-index aman --}}
                                <div class="d-flex justify-content-center gap-2" style="position: relative; z-index: 10;">
                                    <a href="{{ route('admin.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-warning text-white px-3 shadow-sm">
                                        <i class="fas fa-edit fa-xs"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.alat.destroy', $item->id_alat) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus alat ini?')" 
                                          class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-3 shadow-sm">
                                            <i class="fas fa-trash fa-xs"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="opacity-50">
                                    <i class="fas fa-search fa-3x mb-3"></i>
                                    <p class="mb-0">Alat tidak ditemukan atau belum ada data.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $alat->links() }}
    </div>
</div>
@endsection
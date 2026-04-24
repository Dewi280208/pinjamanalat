@extends('layouts.admin')

@section('title', 'Edit Buku - Perpustakaan')

@section('content')
<div class="header">
    <div class="page-title">
        <i class="fas fa-book-medical" style="color: #3b82f6; font-size: 2rem; margin-right: 15px;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.5rem; font-weight: 700;">Edit Data Buku</h1>
            <p class="page-subtitle" style="margin: 0; color: #6b7280;">Memperbarui informasi buku: <strong>{{ $alat->nama_alat }}</strong></p>
        </div>
    </div>
</div>

{{-- Menampilkan Pesan Error jika Validasi Gagal --}}
@if($errors->any())
    <div class="alert alert-danger" style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #fecaca; margin-top: 20px;">
        <i class="fas fa-exclamation-circle"></i> <strong>Ada kesalahan input:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-container" style="margin-top: 20px;">
    {{-- Form tetap mengarah ke update alat agar logic tidak rusak --}}
    <form action="{{ route('admin.alat.update', $alat->id_alat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-section">
            <h4 style="margin-bottom: 15px; color: #1e293b;"><i class="fas fa-info-circle text-primary"></i> Detail Informasi Buku</h4>
            <div class="form-row">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Judul Buku</label>
                    <input type="text" name="nama_alat" class="form-control" placeholder="Masukkan judul buku..." value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Kategori / Rak</label>
                    <select name="id_kategori" class="form-control" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" 
                                {{ (old('id_kategori', $alat->id_kategori) == $kategori->id_kategori) ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4 style="margin-bottom: 15px; color: #1e293b;"><i class="fas fa-boxes text-primary"></i> Manajemen Inventaris</h4>
            <div class="form-row">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Jumlah Stok (Eksemplar)</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $alat->stok) }}" required min="0">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Status Ketersediaan</label>
                    <select name="status" id="status" class="form-control">
                      <option value="Tersedia" {{ $alat->status == 'Tersedia' ? 'selected' : '' }}>Tersedia di Rak</option>
                      <option value="TidakTersedia" {{ $alat->status == 'TidakTersedia' ? 'selected' : '' }}>Sedang Dipinjam / Hilang</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4 style="margin-bottom: 15px; color: #1e293b;"><i class="fas fa-image text-primary"></i> Sampul Buku</h4>
            <label style="display: block; margin-bottom: 10px; font-weight: 600;">Sampul Saat Ini</label>
            @if($alat->gambar)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $alat->gambar) }}" alt="Preview Sampul" 
                         style="width: 100px; height: 140px; object-fit: cover; border-radius: 8px; border: 2px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                </div>
            @else
                <div style="width: 100px; height: 140px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px dashed #cbd5e1; margin-bottom: 10px;">
                    <i class="fas fa-book-open text-muted" style="font-size: 2rem;"></i>
                </div>
                <p style="color: #6b7280; font-size: 0.85em;">Belum ada sampul buku.</p>
            @endif
            <input type="file" name="gambar" class="form-control" style="margin-top: 10px;">
            <small style="color: #6b7280;">Unggah sampul baru (Format: jpg, jpeg, png | Max: 2MB)</small>
        </div>

        <div class="form-footer" style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
            <a href="{{ route('admin.alat.index') }}" class="btn-cancel" style="padding: 10px 20px; border-radius: 8px; background: #f1f5f9; color: #475569; text-decoration: none; font-weight: 600; border: 1px solid #e2e8f0; transition: 0.3s;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn-save" style="padding: 10px 25px; border-radius: 8px; background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; transition: 0.3s;">
                <i class="fas fa-save"></i> Perbarui Data Buku
            </button>
        </div>
    </form>
</div>

<style>
    .page-title { display: flex; align-items: center; padding: 20px 0; }
    .form-container { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
    .form-section { background: #ffffff; padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #f1f5f9; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; transition: 0.2s; background: #f8fafc; }
    .form-control:focus { border-color: #3b82f6; background: #fff; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
    .btn-save:hover { background: #2563eb !important; }
    .btn-cancel:hover { background: #e2e8f0 !important; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endsection
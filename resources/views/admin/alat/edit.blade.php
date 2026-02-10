@extends('layouts.admin')

@section('title', 'Edit Alat - Admin AlatTools')

@section('content')
<div class="header">
    <div class="page-title">
        <i class="fas fa-edit"></i>
        <div>
            <h1>Edit Alat</h1>
            <p class="page-subtitle">Edit data alat: <strong>{{ $alat->nama_alat }}</strong></p>
        </div>
    </div>
</div>

{{-- Menampilkan Pesan Error jika Validasi Gagal --}}
@if($errors->any())
    <div class="alert alert-danger" style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #fecaca;">
        <i class="fas fa-exclamation-circle"></i> <strong>Ada kesalahan:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-container">
    {{-- Form mengarah ke update dengan parameter id_alat --}}
    <form action="{{ route('admin.alat.update', $alat->id_alat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-section">
            <h4 style="margin-bottom: 15px;"><i class="fas fa-info-circle"></i> Informasi Alat</h4>
            <div class="form-row">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nama Alat</label>
                    <input type="text" name="nama_alat" class="form-control" value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Kategori</label>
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
            <h4 style="margin-bottom: 15px;"><i class="fas fa-layer-group"></i> Inventaris</h4>
            <div class="form-row">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $alat->stok) }}" required min="0">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Status Alat</label>
                    <select name="status" id="status" class="form-control">
                      <option value="Tersedia" {{ $alat->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                      <option value="TidakTersedia" {{ $alat->status == 'TidakTersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4 style="margin-bottom: 15px;"><i class="fas fa-image"></i> Media</h4>
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Gambar Saat Ini</label>
            @if($alat->gambar)
                <div class="mb-3">
                    {{-- Path gambar mengarah ke storage --}}
                    <img src="{{ asset('storage/' . $alat->gambar) }}" alt="Preview" 
                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 2px solid #e5e7eb;">
                </div>
            @else
                <p style="color: #6b7280; font-size: 0.9em;">Belum ada gambar.</p>
            @endif
            <input type="file" name="gambar" class="form-control" style="margin-top: 10px;">
            <small style="color: #6b7280;">Format: jpg, jpeg, png (Max: 2MB)</small>
        </div>

        <div class="form-footer" style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
            <a href="{{ route('admin.alat.index') }}" class="btn-cancel" style="padding: 10px 20px; border-radius: 8px; background: #9ca3af; color: white; text-decoration: none; font-weight: 600;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn-save" style="padding: 10px 25px; border-radius: 8px; background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
    .form-container { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .form-section { background: #f8fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #e2e8f0; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; }
    .form-control:focus { border-color: #3b82f6; ring: 2px solid #bfdbfe; }
    @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endsection
@extends('layouts.admin')

@section('title', 'Tambah Buku Baru - Perpustakaan')

@section('content')
<div class="header" style="margin-bottom: 20px;">
    <div class="page-title" style="display: flex; align-items: center; gap: 15px;">
        <i class="fas fa-book-medical" style="font-size: 2.2rem; color: #3498db;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem; color: #2c3e50;">Registrasi Buku Baru</h1>
            <p style="margin: 0; color: #7f8c8d;">Tambahkan koleksi buku baru ke dalam katalog perpustakaan</p>
        </div>
    </div>
</div>

{{-- Alert Error Validasi --}}
@if ($errors->any())
    <div class="alert alert-danger" style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #fecaca;">
        <i class="fas fa-exclamation-circle"></i> <strong>Gagal menyimpan data:</strong>
        <ul style="margin: 5px 0 0 20px; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-header">
        <i class="fas fa-pen-nib"></i> Formulir Input Data Buku
    </div>

    <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="modern-form">
        @csrf
        
        <div class="form-row">
            <div class="form-group">
                <label for="nama_alat">Judul Buku</label>
                <div class="input-container">
                    <i class="fas fa-book icon"></i>
                    <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}" placeholder="Contoh: Laskar Pelangi" required>
                </div>
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori Buku (Rak)</label>
                <div class="input-container">
                    <i class="fas fa-layer-group icon"></i>
                    <select name="id_kategori" id="id_kategori" required>
                        <option value="" disabled selected>Pilih Kategori/Rak</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-row" style="margin-top: 20px;">
            <div class="form-group">
                <label for="stok">Jumlah Eksemplar</label>
                <div class="input-container">
                    <i class="fas fa-copy icon"></i>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Sinopsis / Ringkasan Buku</label>
                <textarea name="deskripsi" id="deskripsi" placeholder="Tuliskan ringkasan singkat isi buku...">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div class="form-row" style="margin-top: 20px;">
            <div class="form-group">
                <label for="status">Status Ketersediaan</label>
                <select name="status" id="status" class="custom-input">
                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia (Ready di Rak)</option>
                    <option value="TidakTersedia" {{ old('status') == 'TidakTersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Unggah Sampul Buku</label>
                <input type="file" name="gambar" id="gambar" class="custom-input file-input">
                <small style="color: #94a3b8; margin-top: 5px;">Format: JPG, PNG (Maks. 2MB)</small>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.alat.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Simpan Buku
            </button>
        </div>
    </form>
</div>

<style>
    /* Card Container */
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        padding: 30px;
        border: 1px solid #f0f0f0;
    }

    .form-header {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid #f8fafc;
        padding-bottom: 15px;
    }

    /* Grid Layout */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: #34495e;
        font-size: 0.9rem;
    }

    /* Input Styling */
    .input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-container .icon {
        position: absolute;
        left: 15px;
        color: #3498db;
    }

    .input-container input, 
    .input-container select, 
    .custom-input, 
    textarea {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid #edf2f7;
        border-radius: 12px;
        outline: none;
        transition: all 0.3s;
        background: #f8fafc;
        font-size: 14px;
        color: #475569;
    }

    textarea {
        padding: 12px 15px;
        min-height: 100px;
        resize: vertical;
    }

    .custom-input { padding-left: 15px; }

    .input-container input:focus, 
    .input-container select:focus, 
    textarea:focus {
        border-color: #3498db;
        background: white;
        box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
    }

    /* Buttons */
    .form-footer {
        margin-top: 40px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        border-top: 1px solid #edf2f7;
        padding-top: 25px;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
        border: 1px solid #e2e8f0;
    }

    .btn-submit {
        background: #3498db;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 6px -1px rgba(52, 152, 219, 0.3);
    }

    .btn-cancel:hover { background: #e2e8f0; color: #475569; }
    .btn-submit:hover { background: #2980b9; transform: translateY(-2px); box-shadow: 0 6px 12px -2px rgba(52, 152, 219, 0.4); }

    @media (max-width: 768px) {
        .form-row { grid-template-columns: 1fr; }
    }
</style>
@endsection
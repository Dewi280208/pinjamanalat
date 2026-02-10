@extends('layouts.admin')

@section('title', 'Tambah Alat Baru - Admin AlatTools')

@section('content')
<div class="header" style="margin-bottom: 20px;">
    <div class="page-title" style="display: flex; align-items: center; gap: 15px;">
        <i class="fas fa-plus-circle" style="font-size: 2rem; color: #3498db;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem; color: #2c3e50;">Tambah Alat Baru</h1>
            <p style="margin: 0; color: #7f8c8d;">Kelola daftar inventaris alat tools secara real-time</p>
        </div>
    </div>
</div>

{{-- Alert Error Validasi --}}
@if ($errors->any())
    <div class="alert alert-danger" style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #fecaca;">
        <i class="fas fa-exclamation-circle"></i> <strong>Gagal menyimpan:</strong>
        <ul style="margin: 5px 0 0 20px; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-header">
        <i class="fas fa-edit"></i> Formulir Data Alat
    </div>

    <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="modern-form">
        @csrf
        
        <div class="form-row">
            <div class="form-group">
                <label for="nama_alat">Nama Alat</label>
                <div class="input-container">
                    <i class="fas fa-toolbox icon"></i>
                    <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}" placeholder="Contoh: Bor Listrik Bosch" required>
                </div>
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori</label>
                <div class="input-container">
                    <i class="fas fa-tags icon"></i>
                    <select name="id_kategori" id="id_kategori" required>
                        <option value="" disabled selected>Pilih Kategori</option>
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
                <label for="stok">Jumlah Stok</label>
                <div class="input-container">
                    <i class="fas fa-boxes icon"></i>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Alat</label>
                <textarea name="deskripsi" id="deskripsi" placeholder="Jelaskan kondisi atau spesifikasi alat...">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div class="form-row" style="margin-top: 20px;">
            <div class="form-group">
                <label for="status">Status Awal</label>
                <select name="status" id="status" class="custom-input">
                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="TidakTersedia" {{ old('status') == 'TidakTersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Alat</label>
                <input type="file" name="gambar" id="gambar" class="custom-input file-input">
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.alat.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Simpan Alat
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
        background: #e74c3c;
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-submit {
        background: #27ae60;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-cancel:hover { background: #c0392b; }
    .btn-submit:hover { background: #219150; transform: translateY(-2px); }

    @media (max-width: 768px) {
        .form-row { grid-template-columns: 1fr; }
    }
</style>
@endsection
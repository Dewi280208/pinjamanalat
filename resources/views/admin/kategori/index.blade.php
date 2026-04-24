@extends('layouts.admin')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">Kelola Kategori Buku</h5>
        <form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari kategori..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-sm btn-primary px-3">Cari</button>
        </form>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="text" name="nama_kategori" class="form-control shadow-sm" placeholder="Nama Kategori Baru..." required>
                <button class="btn btn-primary px-4" type="submit">Tambah</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 10%;" class="text-center">No</th>
                        <th style="width: 60%;" class="text-center">Nama Kategori</th>
                        <th style="width: 30%;" class="text-center">Aksi</th> 
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                    <tr>
                        <td class="text-center text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-bold text-dark ps-5">{{ $k->nama_kategori }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-warning text-white px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $k->id_kategori }}">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>

                                <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">Data kategori tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($kategoris as $k)
<div class="modal fade" id="editModal{{ $k->id_kategori }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.kategori.update', $k->id_kategori) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Edit Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="{{ $k->nama_kategori }}" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
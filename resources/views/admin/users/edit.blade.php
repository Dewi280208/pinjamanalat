@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4 fw-bold">Edit Pengguna</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Pengguna</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-user-edit me-2 text-primary"></i>Ubah Data: {{ $user->username }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.users.update', $user->id_user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control bg-light border-1" 
                                value="{{ $user->username }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control bg-light border-1" 
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <small class="text-muted">Isi minimal 8 karakter jika ingin mengganti.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" class="form-select bg-light border-1" required>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                <option value="peminjam" {{ $user->role == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
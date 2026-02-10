@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h2 class="fw-bold text-dark">Kelola Pengguna</h2>
            <p class="text-muted small">Daftar akun admin, petugas, dan peminjam</p>
        </div>
        
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="Cari user..." 
                   value="{{ request('search') }}" style="width: 250px; border-radius: 5px 0 0 5px;">
            <button type="submit" class="btn btn-primary" style="border-radius: 0 5px 5px 0;">Cari</button>
        </form>
    </div>

    <div class="mb-4">
        <a href="{{ route('admin.users.create') }}" class="btn btn-success px-4 rounded-pill">
            <i class="fas fa-plus-circle me-1"></i> Tambah User
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'admin' ? 'bg-primary' : 'bg-info' }}">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.users.edit', $user->id_user) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" 
                                      onsubmit="return confirm('Yakin mau hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
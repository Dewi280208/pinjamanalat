<div class="sidebar shadow" style="width: 250px; height: 100vh; background: #212529; color: white; position: fixed; left: 0; top: 0; z-index: 1000;">
    <div class="p-4 text-center border-bottom border-secondary">
        <h4 class="fw-bold"><i class="fas fa-tools me-2"></i>AlatTools</h4>
        <small class="text-secondary">Sistem Peminjaman</small>
    </div>
    
    <div class="p-3">
        <div class="card bg-dark border-secondary mb-4">
            <div class="card-body p-3 text-center"> <p class="mb-2 small text-secondary">Selamat Datang,</p>
                <h6 class="fw-bold mb-2">{{ Auth::user()->username }}</h6>
                <div class="d-flex justify-content-center"> <span class="badge bg-primary px-3 py-2">
                        <i class="fas fa-user-shield me-1"></i> Role: {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
            </div>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->is('admin/dashboard') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.users.index') }}" class="nav-link text-white {{ request()->is('admin/users*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-users me-2"></i> Kelola Pengguna
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.alat.index') }}" class="nav-link text-white {{ request()->is('admin/alat*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-boxes me-2"></i> Daftar Alat
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.kategori.index') }}" class="nav-link text-white {{ request()->is('admin/kategori*') ? 'bg-primary rounded active' : '' }}">
                   <i class="fas fa-tags me-2"></i> Kelola Kategori
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.peminjaman.index') }}" class="nav-link text-white {{ request()->is('admin/peminjaman*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-hand-holding me-2"></i> Data Peminjaman
                </a>
            </li>

<li class="nav-item mb-2">
    <a href="{{ route('admin.pengembalian.index') }}" class="nav-link text-white {{ request()->is('admin/pengembalian*') ? 'bg-primary rounded active' : '' }}">
        <i class="fas fa-undo-alt me-2"></i> Pengembalian
    </a>
</li>

<li class="nav-item mb-2">
    <a href="{{ route('admin.log') }}" class="nav-link text-white {{ request()->is('admin/log*') ? 'bg-primary rounded active' : '' }}">
        <i class="fas fa-history me-2"></i> Log Aktivitas
    </a>
</li>
        </ul>
    </div>
</div>
<div class="d-flex flex-column align-items-center w-100 py-4">
    <div class="sidebar-brand d-flex flex-column align-items-center mb-4">
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2"
             style="width: 50px; height: 50px;">
            <i class="fas fa-tools text-white fs-4"></i>
        </div>
        <span class="fw-bold text-white fs-5" style="letter-spacing: 1px;">Peminjaman Alat</span>
    </div>

    <hr class="w-75 border-secondary mb-4">

    <div class="w-100 px-3">
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link text-white {{ request()->is('admin/dashboard') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link text-white {{ request()->is('admin/users*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-users me-2"></i> Kelola Pengguna
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.alat.index') }}"
                   class="nav-link text-white {{ request()->is('admin/alat*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-boxes me-2"></i> Daftar Alat
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.kategori.index') }}"
                   class="nav-link text-white {{ request()->is('admin/kategori*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-tags me-2"></i> Kelola Kategori
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.peminjaman.index') }}"
                   class="nav-link text-white {{ request()->is('admin/peminjaman*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-hand-holding me-2"></i> Data Peminjaman
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.pengembalian.index') }}"
                   class="nav-link text-white {{ request()->is('admin/pengembalian*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-undo-alt me-2"></i> Pengembalian
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.laporan.index') }}"
                   class="nav-link text-white {{ request()->is('admin/laporan*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-file-alt me-2"></i> Laporan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.log') }}"
                   class="nav-link text-white {{ request()->is('admin/log*') ? 'bg-primary rounded active' : '' }}">
                    <i class="fas fa-history me-2"></i> Log Aktivitas
                </a>
            </li>
        </ul>
    </div>
</div>

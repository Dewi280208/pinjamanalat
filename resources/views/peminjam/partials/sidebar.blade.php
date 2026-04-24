<aside class="no-print">
    <div class="p-4 d-flex flex-column align-items-center border-bottom border-secondary">
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2"
             style="width: 50px; height: 50px;">
            <i class="fas fa-tools text-white fs-4"></i>
        </div>
        <span class="fw-bold text-white fs-5" style="letter-spacing: 1px;">Peminjaman Alat</span>
    </div>

    <nav class="flex-grow-1 mt-3">
        {{-- Satu Link Dashboard untuk Semua --}}
        <a href="{{ route('dashboard') }}"
           class="nav-item-custom {{ request()->routeIs('dashboard') ? 'active-sidebar' : '' }}">
            <i class="fas fa-th-large me-3"></i> Dashboard
        </a>

        {{-- Menu Siswa --}}
        @if(Auth::user()->role == 'peminjam' || Auth::user()->role == 'user')
            <div class="px-4 mt-4 mb-2 text-uppercase text-secondary fw-bold" style="font-size: 0.7rem;">Menu Siswa</div>
            <a href="{{ route('peminjam.alat.index') }}"
               class="nav-item-custom {{ request()->routeIs('peminjam.alat.index') ? 'active-sidebar' : '' }}">
                <i class="fas fa-boxes me-3"></i> Daftar Alat
            </a>
            <a href="{{ route('peminjam.peminjaman.index') }}"
               class="nav-item-custom {{ request()->routeIs('peminjam.peminjaman.index') ? 'active-sidebar' : '' }}">
                <i class="fas fa-history me-3"></i> Pinjaman Saya
            </a>
        @endif

        {{-- Menu Petugas --}}
        @if(Auth::user()->role == 'petugas')
            <div class="px-4 mt-4 mb-2 text-uppercase text-secondary fw-bold" style="font-size: 0.7rem;">Menu Petugas</div>
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="nav-item-custom {{ request()->routeIs('petugas.peminjaman.index') ? 'active-sidebar' : '' }}">
                <i class="fas fa-check-square me-3"></i> Persetujuan
            </a>
            <a href="{{ route('petugas.laporan.index') }}"
               class="nav-item-custom {{ request()->routeIs('petugas.laporan.index') ? 'active-sidebar' : '' }}">
                <i class="fas fa-file-alt me-3"></i> Cetak Laporan
            </a>
        @endif
    </nav>
</aside>
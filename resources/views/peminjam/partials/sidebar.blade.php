<aside class="no-print bg-dark border-end border-secondary" style="min-height: 100vh; width: 250px;">
    <div class="d-flex flex-column align-items-center w-100 py-4">
        <div class="sidebar-brand d-flex flex-column align-items-center mb-4 border-bottom border-secondary pb-3 w-100">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-3"
                 style="width: 55px; height: 55px; min-height: 55px;">
                <i class="fas fa-book-open text-white fs-4"></i>
            </div>
            <span class="fw-bold text-white fs-5" style="letter-spacing: 1px;">PERPUSTAKAAN</span>
        </div>

        <nav class="w-100 mt-2">
            {{-- Satu Link Dashboard untuk Semua --}}
            <a href="{{ route('dashboard') }}"
               class="nav-item-custom d-block px-4 py-3 text-decoration-none {{ request()->routeIs('dashboard') ? 'active-sidebar bg-primary text-white' : 'text-secondary' }}">
                <i class="fas fa-th-large me-3"></i> Dashboard
            </a>

            {{-- Menu Siswa (Peminjam) --}}
            @if(Auth::user()->role == 'peminjam' || Auth::user()->role == 'user')
                <div class="px-4 mt-4 mb-2 text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; opacity: 0.6;">Menu Siswa</div>
                
                <a href="{{ route('peminjam.alat.index') }}"
                   class="nav-item-custom d-block px-4 py-2 text-decoration-none {{ request()->routeIs('peminjam.alat.index') ? 'active-sidebar bg-primary text-white' : 'text-secondary' }}">
                    <i class="fas fa-book me-3"></i> Daftar Buku
                </a>
                
                <a href="{{ route('peminjam.peminjaman.index') }}"
                   class="nav-item-custom d-block px-4 py-2 text-decoration-none {{ request()->routeIs('peminjam.peminjaman.index') ? 'active-sidebar bg-primary text-white' : 'text-secondary' }}">
                    <i class="fas fa-history me-3"></i> Pinjaman Saya
                </a>
            @endif

            {{-- Menu Petugas --}}
            @if(Auth::user()->role == 'petugas')
                <div class="px-4 mt-4 mb-2 text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; opacity: 0.6;">Menu Petugas</div>
                
                <a href="{{ route('petugas.peminjaman.index') }}"
                   class="nav-item-custom d-block px-4 py-2 text-decoration-none {{ request()->routeIs('petugas.peminjaman.index') ? 'active-sidebar bg-primary text-white' : 'text-secondary' }}">
                    <i class="fas fa-check-square me-3"></i> Persetujuan
                </a>
                
                <a href="{{ route('petugas.laporan.index') }}"
                   class="nav-item-custom d-block px-4 py-2 text-decoration-none {{ request()->routeIs('petugas.laporan.index') ? 'active-sidebar bg-primary text-white' : 'text-secondary' }}">
                    <i class="fas fa-file-alt me-3"></i> Cetak Laporan
                </a>
            @endif
        </nav>
    </div>
</aside>
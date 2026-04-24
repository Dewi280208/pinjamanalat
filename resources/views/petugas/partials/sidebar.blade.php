<div class="d-flex flex-column align-items-center w-100 py-4" style="min-height: 100vh;">
    <div class="sidebar-brand d-flex flex-column align-items-center mb-4">
        {{-- Ikon Brand: Diubah menjadi ikon buku sesuai gambar --}}
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2"
             style="width: 50px; height: 50px; transition: transform 0.3s;">
            <i class="fas fa-book-open text-white fs-4"></i>
        </div>
        <span class="fw-bold text-white fs-5" style="letter-spacing: 1px;">PERPUSTAKAAN</span>
    </div>

    <hr class="w-75 border-secondary mb-4">

    <div class="list-group list-group-flush w-100">
        {{-- Dashboard --}}
        <a href="{{ route('petugas.dashboard') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->routeIs('petugas.dashboard') ? 'active-menu' : '' }}">
            <i class="fas fa-th-large me-3 icon-sidebar"></i>
            <span>Dashboard</span>
        </a>

        {{-- Peminjaman: Diubah menjadi ikon sirkulasi buku --}}
        <a href="{{ route('petugas.peminjaman.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/peminjaman*') ? 'active-menu' : '' }}">
            <i class="fas fa-book-reader me-3 icon-sidebar"></i>
            <span>Peminjaman</span>
        </a>

        {{-- Pengembalian: Diubah menjadi ikon buku kembali --}}
        <a href="{{ route('petugas.pengembalian.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/pengembalian*') ? 'active-menu' : '' }}">
            <i class="fas fa-exchange-alt me-3 icon-sidebar"></i>
            <span>Pengembalian</span>
        </a>

        {{-- Laporan: Diubah menjadi ikon dokumen laporan --}}
        <a href="{{ route('petugas.laporan.index') }}"
           class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 px-4 d-flex align-items-center {{ request()->is('petugas/laporan*') ? 'active-menu' : '' }}">
            <i class="fas fa-file-invoice me-3 icon-sidebar"></i>
            <span>Laporan</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</div>
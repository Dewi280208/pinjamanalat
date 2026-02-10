<div class="p-3 text-white fw-bold h4">
    <i class="fas fa-tools me-2"></i> AlatTools
    <div class="small fw-normal h6 mt-1">Sistem Peminjaman</div>
</div>

<div class="list-group list-group-flush mx-3 mt-4">
    <a href="{{ route('petugas.dashboard') }}" class="list-group-item list-group-item-action py-2 ripple {{ request()->is('petugas/dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Dashboard</span>
    </a>

    <a href="{{ route('petugas.peminjaman.index') }}" class="list-group-item list-group-item-action py-2 ripple {{ request()->is('petugas/peminjaman*') ? 'active' : '' }}">
        <i class="fas fa-hand-holding-check fa-fw me-3"></i><span>Peminjaman</span>
    </a>

    <a href="{{ route('petugas.pengembalian.monitor') }}" class="list-group-item list-group-item-action py-2 ripple {{ request()->is('petugas/pengembalian*') ? 'active' : '' }}">
        <i class="fas fa-undo fa-fw me-3"></i><span>Pengembalian</span>
    </a>

    <a href="{{ route('petugas.laporan') }}" class="list-group-item list-group-item-action py-2 ripple {{ request()->is('petugas/laporan*') ? 'active' : '' }}">
        <i class="fas fa-print fa-fw me-3"></i><span>Laporan</span>
    </a>
</div>

<div class="mt-auto p-3">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100 border-0 text-start ps-3">
            <i class="fas fa-sign-out-alt me-3"></i> Keluar
        </button>
    </form>
</div>
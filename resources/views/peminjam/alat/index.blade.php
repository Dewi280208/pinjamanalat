{{-- Panggil layout utama biar sidebar dan CSS muncul --}}
@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-search me-2"></i> Daftar Alat Tersedia
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary" width="80">No</th>
                            <th class="py-3 text-secondary">Nama Alat</th>
                            <th class="py-3 text-secondary">Kategori</th>
                            <th class="py-3 text-secondary">Stok</th>
                            <th class="py-3 text-secondary text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alats as $index => $item)
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3">
                                            <i class="fas fa-tools text-primary"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $item->nama_alat }}</span>
                                    </div>
                                </td>
                                <td>
                                    {{-- Merapikan warna badge kategori agar tidak tabrakan dengan status --}}
                                    <span class="badge rounded-pill bg-light text-dark border px-3">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->stok > 0)
                                        <span class="text-success fw-bold">
                                            <i class="fas fa-check-circle me-1"></i> {{ $item->stok }} Unit
                                        </span>
                                    @else
                                        <span class="text-danger fw-bold">
                                            <i class="fas fa-times-circle me-1"></i> Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" 
                                            data-bs-toggle="modal" data-bs-target="#modalPinjam{{ $item->id_alat }}"
                                            {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-paper-plane me-1"></i> Ajukan Pinjaman
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal Form Pinjam --}}
                            <div class="modal fade" id="modalPinjam{{ $item->id_alat }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title fw-bold">Form Pinjam: {{ $item->nama_alat }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('peminjam.alat.pinjam', $item->id_alat) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                {{-- Input Jumlah --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Jumlah Pinjam</label>
                                                    <input type="number" name="jumlah_pinjam" class="form-control shadow-sm" min="1" max="{{ $item->stok }}" value="1" required>
                                                    <div class="form-text mt-2 text-muted">
                                                        <i class="fas fa-info-circle me-1"></i> Maksimal stok: {{ $item->stok }} unit.
                                                    </div>
                                                </div>

                                                {{-- Input Kalender --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Tanggal Pengembalian</label>
                                                    <input type="date" name="tanggal_kembali" class="form-control shadow-sm" 
                                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                                           max="{{ date('Y-m-d', strtotime('+5 days')) }}" 
                                                           required>
                                                    <div class="form-text mt-2 text-muted">
                                                        <i class="fas fa-calendar-alt me-1"></i> Maksimal peminjaman 5 hari.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-0">
                                                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary px-4 shadow-sm">Kirim Permintaan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                        <p class="text-muted mb-0">Belum ada alat yang bisa dipinjam saat ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-book me-2"></i> Daftar Koleksi Perpustakaan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary text-uppercase" width="50">NO</th>
                            <th class="py-3 text-secondary text-uppercase" width="100">SAMPUL</th>
                            <th class="py-3 text-secondary text-uppercase">NAMA BUKU</th>
                            <th class="py-3 text-secondary text-uppercase">KATEGORI</th>
                            <th class="py-3 text-secondary text-uppercase">STOK</th>
                            <th class="py-3 text-secondary text-uppercase">STATUS</th>
                            <th class="py-3 text-secondary text-uppercase text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alats as $index => $item)
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td>
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" 
                                             class="rounded shadow-sm border" 
                                             style="width: 60px; height: 80px; object-fit: cover;"
                                             alt="Sampul"
                                             onerror="this.onerror=null;this.src='https://via.placeholder.com/60x80?text=No+Image';">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm border" 
                                             style="width: 60px; height: 80px;">
                                            <i class="fas fa-image fa-lg text-muted opacity-50"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-uppercase" style="font-size: 0.85rem;">
                                        {{ $item->nama_alat }}
                                    </div>
                                    <small class="text-primary fw-bold">ID: {{ $item->id_alat }}</small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border px-3">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold {{ $item->stok > 0 ? 'text-dark' : 'text-danger' }}">
                                        {{ $item->stok }} <small class="text-muted">Eks.</small>
                                    </div>
                                </td>
                                <td>
                                    @if($item->stok > 0)
                                        <span class="badge bg-success-soft text-success border border-success px-2 py-1">
                                            <i class="fas fa-check-circle me-1"></i> Tersedia
                                        </span>
                                    @else
                                        <span class="badge bg-danger-soft text-danger border border-danger px-2 py-1">
                                            <i class="fas fa-times-circle me-1"></i> Kosong
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <button type="button" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm fw-bold" 
                                            data-bs-toggle="modal" data-bs-target="#modalPinjam{{ $item->id_alat }}"
                                            {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-hand-holding me-1"></i> Pinjam
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal Form Pinjam --}}
                            <div class="modal fade" id="modalPinjam{{ $item->id_alat }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header bg-primary text-white border-0">
                                            <h5 class="modal-title fw-bold">Konfirmasi Pinjaman</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        
                                        {{-- PERBAIKAN: Form Action tanpa parameter ID di URL --}}
                                        <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
                                            @csrf
                                            {{-- ID dikirim melalui input hidden --}}
                                            <input type="hidden" name="id_alat" value="{{ $item->id_alat }}">
                                            
                                            <div class="modal-body p-4">
                                                <div class="text-center mb-4">
                                                    @if($item->foto)
                                                        <img src="{{ asset('storage/' . $item->foto) }}" class="img-thumbnail mb-2" style="height: 120px;" onerror="this.src='https://via.placeholder.com/100x150?text=No+Image';">
                                                    @endif
                                                    <p class="text-muted mb-1">Anda akan meminjam:</p>
                                                    <h5 class="fw-bold">{{ $item->nama_alat }}</h5>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small text-muted">JUMLAH PINJAM</label>
                                                    <input type="number" name="jumlah_pinjam" class="form-control" min="1" max="{{ $item->stok }}" value="1" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small text-muted">TANGGAL KEMBALI</label>
                                                    <input type="date" name="batas_kembali" class="form-control" 
                                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-0">
                                                <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Proses Pinjam</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada koleksi buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: #e8f5e9; }
    .bg-danger-soft { background-color: #ffebee; }
    .table thead th { font-size: 0.75rem; letter-spacing: 1px; }
</style>
@endsection
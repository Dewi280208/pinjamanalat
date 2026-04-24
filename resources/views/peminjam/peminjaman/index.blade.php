@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-history me-2"></i> Riwayat Pinjaman Saya
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary" width="50">No</th>
                            <th class="py-3 text-secondary">Nama Buku</th>
                            <th class="py-3 text-secondary text-center">Jumlah</th>
                            <th class="py-3 text-secondary text-center">Tgl Pinjam</th>
                            <th class="py-3 text-secondary text-center">Batas Kembali</th>
                            <th class="py-3 text-secondary text-center">Status Buku</th>
                            <th class="py-3 text-secondary text-center">Denda</th>
                            <th class="py-3 text-secondary text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $index => $p)
                            @php
                                $status = strtolower((string) $p->status);
                                
                                $badge = match($status) {
                                    'pending'         => 'bg-warning text-dark',
                                    'dipinjam'        => 'bg-primary text-white',
                                    'proses kembali'  => 'bg-info text-dark',
                                    'selesai'         => 'bg-success text-white',
                                    'ditolak'         => 'bg-danger text-white',
                                    default           => 'bg-secondary text-white',
                                };

                                $denda = abs($p->pengembalian->denda ?? ($p->denda ?? 0));
                            @endphp
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->alat->nama_alat ?? 'Alat Dihapus' }}</div>
                                    <small class="text-muted">{{ $p->alat->kategori->nama_kategori ?? 'Umum' }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $p->jumlah_pinjam }}</td>
                                
                                <td class="text-center">
                                    <small>{{ $p->tanggal_pinjam ? \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') : '-' }}</small>
                                </td>

                                <td class="text-center fw-semibold text-primary">
                                    @if($p->tanggal_kembali)
                                        <small>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</small>
                                    @else
                                        <span class="text-muted fw-normal">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $badge }} px-3 py-2 text-uppercase" style="font-size: 0.65rem; min-width: 90px;">
                                        {{ $status }}
                                    </span>
                                </td>

                                {{-- Kolom Denda --}}
                                <td class="text-center">
                                    @if($denda > 0)
                                        <div class="fw-bold text-danger">Rp {{ number_format($denda, 0, ',', '.') }}</div>
                                        @if($p->status_denda == 'lunas')
                                            <span class="badge bg-success" style="font-size: 0.6rem;">Lunas</span>
                                        @else
                                            <span class="badge bg-danger" style="font-size: 0.6rem;">Belum Bayar</span>
                                        @endif
                                    @else
                                        <small class="text-success">Tidak Ada</small>
                                    @endif
                                </td>

                                {{-- Kolom Aksi Tombol Kembalikan --}}
                                <td class="text-center">
                                    @if($status == 'dipinjam')
                                        <form action="{{ route('peminjam.peminjaman.kembalikan', $p->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning fw-bold" onclick="return confirm('Apakah Anda ingin mengajukan pengembalian alat ini?')">
                                                <i class="fas fa-undo-alt me-1"></i> Kembalikan
                                            </button>
                                        </form>
                                    @elseif($status == 'proses kembali')
                                        <small class="text-info fw-bold italic">Menunggu Verifikasi</small>
                                    @elseif($status == 'pending')
                                        <small class="text-muted italic">Menunggu Persetujuan</small>
                                    @else
                                        <i class="fas fa-check-double text-success"></i>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                        <p class="text-muted mb-0">Kamu belum memiliki riwayat peminjaman.</p>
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
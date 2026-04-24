@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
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
                            <th class="px-4 py-3 text-secondary" width="70">No</th>
                            <th class="py-3 text-secondary">Nama Alat</th>
                            <th class="py-3 text-secondary">Kategori</th>
                            <th class="py-3 text-secondary text-center">Jumlah</th>
                            <th class="py-3 text-secondary text-center">Tgl Pinjam</th>
                            <th class="py-3 text-secondary text-center">Tgl Kembali</th>
                            <th class="py-3 text-secondary text-center">Status Alat</th>
                            <th class="py-3 text-secondary text-center">Nominal Denda</th>
                            <th class="py-3 text-secondary text-center">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $index => $p)
                            @php
                                $status = strtolower((string) $p->status);
                                
                                $badge = match($status) {
                                    'pending'  => 'bg-warning text-dark',
                                    'dipinjam' => 'bg-primary text-white',
                                    'kembali'  => 'bg-info text-dark',
                                    'selesai'  => 'bg-success text-white',
                                    'ditolak'  => 'bg-danger text-white',
                                    default    => 'bg-secondary text-white',
                                };

                                // Gunakan abs() untuk menghilangkan tanda minus pada nominal denda
                                $denda = abs($p->pengembalian->denda ?? ($p->denda ?? 0));
                            @endphp
                            <tr>
                                <td class="px-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $p->alat->nama_alat ?? 'Alat Dihapus' }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border px-3">
                                        {{ $p->alat->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold">{{ $p->jumlah_pinjam }}</td>
                                
                                <td class="text-center">
                                    {{ $p->tanggal_pinjam ? \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') : '-' }}
                                </td>

                                <td class="text-center fw-semibold text-primary">
                                    @if($p->tanggal_kembali)
                                        {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                                    @else
                                        <span class="text-muted fw-normal">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $badge }} px-3 py-2 text-uppercase" style="font-size: 0.7rem; min-width: 85px;">
                                        {{ $status }}
                                    </span>
                                </td>

                                {{-- Nominal Denda --}}
                                <td class="text-center fw-bold {{ $denda > 0 ? 'text-danger' : 'text-success' }}">
                                    @if($denda > 0)
                                        Rp {{ number_format($denda, 0, ',', '.') }}
                                    @else
                                        <small class="text-success">Tidak Ada</small>
                                    @endif
                                </td>

                                {{-- Status Bayar Denda --}}
                                <td class="text-center">
                                    @if($denda > 0)
                                        @if($p->status_denda == 'lunas')
                                            <span class="badge bg-success shadow-sm"><i class="fas fa-check-circle me-1"></i> Lunas</span>
                                        @else
                                            <span class="badge bg-danger shadow-sm"><i class="fas fa-exclamation-circle me-1"></i> Belum Bayar</span>
                                            <div class="small text-muted mt-1" style="font-size: 0.65rem;">Harap lapor petugas</div>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                        <p class="text-muted mb-0">Kamu belum pernah meminjam alat apapun.</p>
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
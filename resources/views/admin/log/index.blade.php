@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mt-4 fw-bold text-dark">Log Aktivitas</h2>
            <p class="text-muted">Menampilkan riwayat sistem secara real-time</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary px-3 py-2 rounded-pill">
                Total Riwayat: {{ $logs->total() }} Data
            </span>
        </div>
    </div>
    
    <div class="card shadow-sm border-0">
        <div class="card-body p-0"> {{-- P-0 biar tabelnya full ke pinggir card --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small text-uppercase">No</th>
                            <th class="py-3 text-secondary small text-uppercase">User</th>
                            <th class="py-3 text-secondary small text-uppercase">Waktu Aktivitas</th>
                            <th class="py-3 text-secondary small text-uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                        <tr>
                            <td class="ps-4 text-muted">{{ $logs->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-2 bg-soft-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background: #e7f1ff;">
                                        <i class="fas fa-user-circle text-primary"></i>
                                    </div>
                                    <span class="fw-bold text-dark">{{ $log->user->username ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="text-muted small">
                                <i class="far fa-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($log->tanggal_aktivitas)->format('d M Y, H:i') }}
                            </td>
                            <td>
                                @if(str_contains(strtolower($log->aktivitas), 'tambah'))
                                    <span class="badge rounded-pill bg-success px-3">
                                        <i class="fas fa-plus-circle me-1"></i> {{ $log->aktivitas }}
                                    </span>
                                @elseif(str_contains(strtolower($log->aktivitas), 'hapus'))
                                    <span class="badge rounded-pill bg-danger px-3">
                                        <i class="fas fa-trash-alt me-1"></i> {{ $log->aktivitas }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-primary px-3">
                                        <i class="fas fa-info-circle me-1"></i> {{ $log->aktivitas }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <p class="text-muted">Belum ada aktivitas yang tercatat di sistem.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination Styling --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Dashboard - Admin AlatTools')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div class="page-title">
        <i class="fas fa-tachometer-alt" style="font-size: 2rem; color: #3498db;"></i>
        <div>
            <h1 style="margin: 0; font-size: 1.8rem;">Dashboard Admin</h1>
            <p style="margin: 0; color: #7f8c8d;">Ringkasan aktivitas sistem peminjaman hari ini</p>
        </div>
    </div>
</div>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #3498db;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">TOTAL UNIT ALAT</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $totalStok ?? 0 }}</p>
            </div>
            <i class="fas fa-toolbox" style="font-size: 2rem; color: rgba(52, 152, 219, 0.2);"></i>
        </div>
    </div>

    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #27ae60;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">TERSEDIA</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $tersediaCount ?? 0 }}</p>
            </div>
            <i class="fas fa-check-circle" style="font-size: 2rem; color: rgba(39, 174, 96, 0.2);"></i>
        </div>
    </div>

    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #f1c40f;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">SEDANG DIPINJAM</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">{{ $dipinjamCount ?? 0 }}</p>
            </div>
            <i class="fas fa-hand-holding" style="font-size: 2rem; color: rgba(241, 196, 15, 0.2);"></i>
        </div>
    </div>

    <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">TOTAL DENDA</h3>
                <p style="font-size: 1.5rem; font-weight: bold; margin: 0;">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: rgba(231, 76, 60, 0.2);"></i>
        </div>
    </div>
</div>

<div class="welcome-banner" style="margin-top: 30px; background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); padding: 30px; border-radius: 15px; color: white; margin-bottom: 30px;">
    <h2 style="margin: 0;">Halo, Admin! 👋</h2>
    <p style="margin: 10px 0 0 0; opacity: 0.9;">Gunakan menu di samping untuk mengelola data alat, kategori, dan pengguna sistem peminjaman.</p>
</div>
            </table>
        </div>
    </div>
</div>
@endsection
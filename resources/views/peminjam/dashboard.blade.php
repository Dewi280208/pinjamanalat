<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ Auth::user()->role }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Mengambil CSS yang kamu berikan tadi */
        :root {
            --primary: #4e73df; --primary-dark: #2e59d9; --secondary: #858796;
            --success: #1cc88a; --info: #36b9cc; --warning: #f6c23e;
            --danger: #e74a3b; --light: #f8f9fc; --dark: #5a5c69;
            --sidebar-bg: #2c3e50; --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f5f7fa; display: flex; min-height: 100vh; color: #333; }

        .sidebar { width: 250px; background-color: var(--sidebar-bg); color: #fff; position: fixed; height: 100vh; overflow-y: auto; z-index: 100; }
        .sidebar-header { padding: 20px; background-color: #1a252f; text-align: center; }
        .sidebar-menu { padding: 20px 0; }
        .sidebar-menu ul { list-style: none; }
        .sidebar-menu a { display: flex; align-items: center; padding: 12px 20px; color: #b7c0cd; text-decoration: none; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: var(--primary); color: #fff; }
        .sidebar-menu i { margin-right: 10px; width: 20px; text-align: center; }

        .main-content { flex: 1; margin-left: 250px; padding: 20px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; background-color: #fff; padding: 15px 25px; border-radius: 10px; box-shadow: var(--card-shadow); margin-bottom: 25px; }
        
        .dashboard-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background-color: #fff; border-radius: 10px; padding: 20px; box-shadow: var(--card-shadow); border-left: 5px solid var(--primary); position: relative; }
        .card-title { font-size: 0.8rem; color: var(--secondary); text-transform: uppercase; font-weight: 700; }
        .card-value { font-size: 1.5rem; font-weight: 700; margin-top: 5px; }
        .card-icon { position: absolute; top: 20px; right: 20px; font-size: 2rem; opacity: 0.1; }

        .logout-btn { background: none; border: none; color: #b7c0cd; cursor: pointer; width: 100%; text-align: left; font-size: inherit; font-family: inherit; display: flex; align-items: center; padding: 12px 20px; }
        .logout-btn:hover { background-color: var(--danger); color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-toolbox"></i> AlatTools</h2>
            <p>Sistem Peminjaman</p>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="{{ route('dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="{{ route('peminjam.alat.index') }}"><i class="fas fa-tools"></i> Daftar Alat</a></li>
                <li><a href="#"><i class="fas fa-history"></i> Pinjaman Saya</a></li>
                <hr style="opacity: 0.1; margin: 10px 20px;">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="user-info">
                <h4 style="text-transform: capitalize;">Halo, {{ Auth::user()->username }}!</h4>
                <p style="font-size: 0.8rem; color: var(--secondary);">Role: {{ Auth::user()->role }}</p>
            </div>
            <div class="date-info">
                <i class="fas fa-calendar-alt"></i> {{ date('d M Y') }}
            </div>
        </div>

        <div class="dashboard-cards">
            <div class="card" style="border-left-color: var(--primary);">
                <div class="card-title">Peminjaman Aktif</div>
                <div class="card-value">0</div>
                <div class="card-icon"><i class="fas fa-clipboard-list"></i></div>
            </div>
            <div class="card" style="border-left-color: var(--success);">
                <div class="card-title">Alat Tersedia</div>
                <div class="card-value">150+</div>
                <div class="card-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="card" style="border-left-color: var(--warning);">
                <div class="card-title">Permintaan Pending</div>
                <div class="card-value">0</div>
                <div class="card-icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
        </div>

        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: var(--card-shadow); text-align: center;">
            <img src="https://illustrations.popsy.co/gray/welcome.svg" alt="Welcome" style="width: 200px; margin-bottom: 20px;">
            <h3>Selamat Datang di Panel {{ ucfirst(Auth::user()->role) }}</h3>
            <p style="color: var(--secondary);">Silakan pilih menu di samping untuk mulai mengelola alat.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat - AlatTools</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Menggunakan CSS yang sama dengan Dashboard agar konsisten */
        :root {
            --sidebar-bg: #2c3e50; --primary: #4e73df; --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f5f7fa; display: flex; min-height: 100vh; }

        /* Sidebar Style */
        .sidebar { width: 250px; background-color: var(--sidebar-bg); color: #fff; position: fixed; height: 100vh; }
        .sidebar-header { padding: 20px; text-align: center; background: #1a252f; }
        .sidebar-menu a { display: flex; align-items: center; padding: 15px 20px; color: #b7c0cd; text-decoration: none; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: var(--primary); color: #fff; }
        .sidebar-menu i { margin-right: 10px; width: 20px; text-align: center; }

        /* Content Style */
        .main-content { flex: 1; margin-left: 250px; padding: 25px; }
        .topbar { background: white; padding: 20px; border-radius: 10px; box-shadow: var(--card-shadow); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: var(--card-shadow); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 12px; background: #f8f9fc; color: #858796; text-transform: uppercase; font-size: 0.75rem; border-bottom: 2px solid #e3e6f0; }
        td { padding: 12px; border-bottom: 1px solid #e3e6f0; font-size: 0.9rem; }
        
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 0.75rem; font-weight: bold; }
        .btn-pinjam { background: var(--primary); color: white; border: none; padding: 6px 15px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-toolbox"></i> AlatTools</h3>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="{{ route('peminjam.alat.index') }}" class="active"><i class="fas fa-tools"></i> Daftar Alat</a>
            <a href="#"><i class="fas fa-history"></i> Pinjaman Saya</a>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#b7c0cd; padding:15px 20px; cursor:pointer; text-align:left; width:100%; font-size:16px;">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h4>Daftar Alat Tersedia</h4>
            <div style="font-size: 0.8rem; color: #858796;"><i class="fas fa-calendar"></i> {{ date('d M Y') }}</div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alats as $alat)
                    <tr>
                        <td><strong>{{ $alat['nama'] }}</strong></td>
                        <td>{{ $alat['kategori'] }}</td>
                        <td>
                            <span class="badge" style="background: {{ $alat['status'] == 'Tersedia' ? '#1cc88a' : '#e74a3b' }}">
                                {{ $alat['status'] }}
                            </span>
                        </td>
                        <td><button class="btn-pinjam">Pinjam</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
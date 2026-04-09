<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SIPUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { 
        background-color: #f4f7fe; 
        display: flex; 
        min-height: 100vh; 
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #4F628E, #3B4D72);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .sidebar h2 {
            font-size: 24px; 
            margin-bottom: 40px; 
            text-align: center; 
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
            font-size: 14px;
            font-weight: 500;
        }
        
        .sidebar a:hover, .sidebar a.active { 
            background: rgba(255, 255, 255, 0.2); 
            color: white; 
        }

        .main-content { flex: 1; margin-left: 260px; padding: 40px; }
        
        header {
            display: flex; 
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: white; 
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }

        header h2 { font-size: 20px; color: #3B4D72; }

        .admin-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); 
            gap: 25px; 
        }

        .stat-card {
            background: white; 
            padding: 25px; 
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            transition: 0.3s;
            border: 1px solid #eef0f7; 
        }

        .stat-card:hover { 
        transform: translateY(-5px); 
        }

        .stat-card h4 { 
        color: #777; 
        font-size: 13px; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        }

        .stat-card h1 { 
        color: #3B4D72; 
        font-size: 32px; 
        margin-top: 10px; 
        }

        .section-title {
            margin: 40px 0 20px 0;
            color: #3B4D72;
            font-size: 18px;
            font-weight: 700;
        }

        .data-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .admin-table th {
            padding: 12px;
            border-bottom: 2px solid #f4f7fe;
            color: #3B4D72;
        }

        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #f4f7fe;
            color: #555;
        }

        .status-badge {
            background: #e1f5fe;
            color: #039be5;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-logout {
            color: #ff9b9b;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            margin-top: auto;
            padding: 10px 15px;
        }

        .btn-action {
            background-color: #6FA8DC;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>SIPUS</h2> 
        <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('admin.buku') }}">Data Buku</a>
        <a href="{{ route('admin.anggota') }}">Data Anggota</a>
        <a href="{{ route('admin.transaksi') }}" class="nav-item">
        <i class="fas fa-exchange-alt"></i> 
        <span>Data Transaksi</span>
        </a>
        
        <a href="{{ route('logout-admin') }}" 
        onclick="return confirm('Yakin mau keluar?')"
        style="color: #ff9b9b; text-decoration: none; font-weight: 600; font-size: 13px; padding: 10px 15px; display: block; margin-top: auto;">
        LOGOUT
        </a>
</div>
    </div>

    <div class="main-content">
        <header>
            <h2>Halo, Admin!</h2>
            </header>

            <div class="admin-grid">
                <div class="stat-card">
                    <h4>Total Koleksi Buku</h4>
                    <h1>{{ $total_buku }}</h1>
                </div>
                <div class="stat-card">
                    <h4>Peminjaman Aktif</h4>
                    <h1>{{ $peminjaman_aktif }}</h1>
                </div>
                <div class="stat-card">
                    <h4>Total Anggota</h4>
                    <h1>{{ $total_anggota }}</h1>
                </div>
            </div>

            <h3 class="section-title">Monitoring Transaksi Terbaru</h3>
            
            <div class="data-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $no => $t)
                        <tr>
                            <td>{{ $no + 1 }}</td>
                            <td>{{ $t->nama_siswa }}</td>
                            <td>{{ $t->judul_buku }}</td>
                            <td>{{ $t->tanggal_pinjam }}</td>
                            <td>
                                <span class="status-badge">{{ $t->status }}</span>
                            </td>
                            <td style="display: flex; gap: 5px;">
                                <a href="{{ route('transaksi.detail', $t->id_peminjaman) }}" class="btn-detail" style="background-color: #17a2b8; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;">
                                    Detail
                                </a>

                                <form action="{{ route('transaksi.destroy', $t->id_peminjaman) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; font-size: 12px; cursor: pointer;" onclick="return confirm('Yakin mau hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; color: #999;">
                                <i class="fas fa-info-circle"></i> Belum ada data peminjaman siswa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</body>
</html>
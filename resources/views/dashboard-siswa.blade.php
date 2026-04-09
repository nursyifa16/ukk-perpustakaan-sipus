<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SIPUS</title>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body { b
        ackground-color: #f4f7fe; 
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
        }
        
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
        }

        .sidebar a:hover, .sidebar a.active { 
        background: rgba(255, 255, 255, 0.2); 
        color: white; 
        }

        .main-content { 
        flex: 1; 
        margin-left: 260px; 
        padding: 40px; 
        }

        header {
            display: flex; 
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: white; padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }

        .book-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); 
            gap: 25px; 
        }

        .book-card {
            background: white; 
            padding: 20px; 
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            transition: 0.3s;
            border: 1px solid #eef0f7; 
            text-align: center;
        }

        .book-card:hover { transform: translateY(-5px); }

        .book-cover {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .book-card h4 { 
        color: #333; 
        margin: 5px 0; 
        font-size: 16px; 
        }

        .book-card p { 
        color: #777; 
        font-size: 13px; 
        margin-bottom: 15px; 
        }

        .btn-pinjam {
            background-color: #6FA8DC;
            color: white;
            padding: 10px;
            text-align: center;
            display: block;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            border: none;
        }

        .btn-pinjam:hover { 
        background-color: #3B4D72; 
        }
        
        .stok-info { 
        font-size: 12px; 
        font-weight: 700; 
        color: #6FA8DC; 
        margin-bottom: 10px; 
        display: block; 
        }

        .loan-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .loan-table { 
        width: 100%; 
        border-collapse: collapse; 
        text-align: left; 
        }

        .loan-table th, .loan-table td { 
        padding: 12px; 
        border-bottom: 1px solid #f4f7fe; 
        }

        .status-badge {
            background: #e1f5fe;
            color: #039be5;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-kembali {
            background-color: #ffc107; 
            color: #000; 
            border: none;
            padding: 5px 10px; 
            border-radius: 5px; 
            font-size: 12px; 
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>SIPUS</h2>
        <a href="?page=katalog" class="{{ !request('page') || request('page') == 'katalog' ? 'active' : '' }}">Katalog Buku</a>
        <a href="?page=pinjam" class="{{ request('page') == 'pinjam' ? 'active' : '' }}">Peminjaman Saya</a>
        <a href="{{ url('/logout') }}" style="margin-top: auto; color: #ffadad;" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
    </div>

    <div class="main-content">
        <header>
            <div class="user-info">
                <h3>Halo, {{ auth()->guard('siswa')->user()->nama_siswa ?? 'Siswa' }}!</h3>
                <p>Selamat datang di Sistem Informasi Perpustakaan.</p>
            </div>
        </header>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                {{ session('success') }}
            </div>
        @endif

        @if(!request('page') || request('page') == 'katalog')
            <h3 style="margin-bottom: 20px; color: #3B4D72;">Katalog Buku Tersedia</h3>
            <div class="book-grid">
                @foreach($buku as $b)
                <div class="book-card">
                   <img src="https://ui-avatars.com/api/?name={{ urlencode($b->judul_buku) }}&background=random&color=fff&size=500&bold=true&font-size=0.33" 
                        class="book-cover" 
                        style="width: 100%; height: 180px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;"
                        alt="{{ $b->judul_buku }}">
                    <h4>{{ $b->judul_buku }}</h4>
                    <p>{{ $b->pengarang }}</p>
                    <span class="stok-info">Stok Tersedia: {{ $b->stok }}</span>
                    <a href="{{ url('/pinjam/'.$b->id_buku) }}" class="btn-pinjam">Pinjam Buku</a>
                </div>
                @endforeach
            </div>

        @elseif(request('page') == 'pinjam')
            <h3 style="margin-bottom: 20px; color: #3B4D72;">Buku yang Sedang Saya Pinjam</h3>
            <div class="loan-container">
                <table class="loan-table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjaman_saya as $p)
                        <tr>
                            <td><strong>{{ $p->judul_buku }}</strong></td>
                            <td>{{ date('d M Y', strtotime($p->tanggal_pinjam)) }}</td>
                            <td><span class="status-badge">{{ $p->status }}</span></td>
                            <td>
                                @if($p->status != 'kembali')
                                    <form action="{{ url('/kembalikan/'.$p->id_peminjaman) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-kembali" onclick="return confirm('Kembalikan buku?')">Kembalikan</button>
                                    </form>
                                @else
                                    <span style="color: #28a745; font-size: 12px;">✔️ Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center; color:#999; padding:20px;">Belum ada pinjaman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div> 
        @endif 
    </div> 
</body>
</html>
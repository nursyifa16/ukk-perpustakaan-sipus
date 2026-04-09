<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku | SIPUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f4f7fe; display: flex; min-height: 100vh; }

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
            margin-bottom: 30px;
            background: white; padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }

        .btn-tambah {
            background-color: #6FA8DC;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: 0.3s;
            border: none;
        }
        .btn-tambah:hover { 
        background-color: #3B4D72; 
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .data-table th { 
        padding: 15px; 
        border-bottom: 2px solid #f4f7fe; 
        color: #3B4D72; 
        }

        .data-table td { 
        padding: 15px; 
        border-bottom: 1px solid #f4f7fe; 
        color: #555; 
        }

        .btn-edit { 
        color: #ffc107; 
        text-decoration: none; 
        margin-right: 10px; 
        font-weight: 600; 
        }

        .btn-hapus { 
        color: #ff5b5b; 
        text-decoration: none;
        font-weight: 600; 
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>SIPUS</h2>
        <a href="/dashboard-admin">Dashboard</a>
        <a href="/admin/buku" class="active">Data Buku</a>
        <a href="/admin/anggota">Data Anggota</a>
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

    <div class="main-content">
        <header>
            <div>
                <h2 style="color: #3B4D72;">Data Buku</h2>
                <p style="color: #999; font-size: 12px; margin-top: 5px;">Manajemen koleksi buku perpustakaan.</p>
            </div>
            <button onclick="bukaModal()" class="btn-tambah" style="cursor:pointer;">+ TAMBAH BUKU</button>
        </header>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data_buku as $no => $b)
                    <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $b->judul_buku }}</td>
                    <td>{{ $b->pengarang }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
                        <a href="{{ route('admin.editBuku', $b->id_buku) }}" class="btn-edit">Edit</a>
                        <a href="{{ route('admin.hapusBuku', $b->id_buku) }}" class="btn-hapus" onclick="return confirm('Yakin mau hapus buku ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
                </tbody>
           </table>
        </div>
    </div> <div id="modalTambah" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; padding:30px; border-radius:15px; width:400px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">
            <h3 style="color:#3B4D72; margin-bottom:20px;">Tambah Buku Baru</h3>
            <form action="{{ route('admin.simpanBuku') }}" method="POST">
                @csrf
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-size:12px; margin-bottom:5px; color:#777;">Judul Buku</label>
                    <input type="text" name="judul" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" required>
                </div>
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-size:12px; margin-bottom:5px; color:#777;">Penulis</label>
                    <input type="text" name="penulis" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" required>
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:12px; margin-bottom:5px; color:#777;">Stok</label>
                    <input type="number" name="stok" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;" required>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn-tambah" style="flex:1; cursor:pointer;">SIMPAN</button>
                    <button type="button" onclick="tutupModal()" style="flex:1; background:#eee; border:none; padding:10px; border-radius:8px; cursor:pointer; font-weight:600; color:#777;">BATAL</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModal() {
            document.getElementById('modalTambah').style.display = 'flex';
        }

        function tutupModal() {
            document.getElementById('modalTambah').style.display = 'none';
        }
    </script>

</body>
</html>
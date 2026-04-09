<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku | SIPUS</title>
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
        background: white; 
        padding: 20px 30px; 
        border-radius: 15px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.03); 
        }

        .form-container { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        max-width: 600px; 
        }

        .btn-simpan { 
        background-color: #6FA8DC; 
        color: white; 
        padding: 10px 25px; 
        border: none; 
        border-radius: 8px; 
        font-weight: 600; cursor: pointer; 
        transition: 0.3s; 
        }

        .btn-simpan:hover { 
        background-color: #3B4D72; 
        }

        .btn-batal { 
        background-color: #eee; 
        color: #777; 
        padding: 10px 25px; 
        border: none; 
        border-radius: 8px; 
        font-weight: 600; 
        text-decoration: none; 
        display: inline-block; 
        text-align: center; 
        }

        input { 
        width: 100%; 
        padding: 12px; 
        border: 1px solid #ddd; 
        border-radius: 8px; 
        margin-top: 5px; 
        margin-bottom: 20px; 
        }

        label { 
        font-size: 13px; 
        color: #3B4D72; 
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
        <a href="/admin/transaksi">Laporan</a>
    </div>

    <div class="main-content">
        <header>
            <div>
                <h2 style="color: #3B4D72;">Edit Data Buku</h2>
                <p style="color: #999; font-size: 12px; margin-top: 5px;">Perbarui informasi koleksi buku perpustakaan.</p>
            </div>
        </header>

        <div class="form-container">
            <form action="{{ route('admin.updateBuku', $buku->id_buku) }}" method="POST">
            @csrf            
            <label>Judul Buku</label>
            <input type="text" name="judul" value="{{ $buku->judul_buku }}" required>

            <label>Penulis</label>
            <input type="text" name="penulis" value="{{ $buku->pengarang }}" required>

            <label>Stok</label>
            <input type="number" name="stok" value="{{ $buku->stok }}" required>

            <div style="display: flex; gap: 10px; margin-top: 10px;">
                <button type="submit" class="btn-simpan">UPDATE DATA</button>
                <a href="/admin/buku" class="btn-batal">BATAL</a>
            </div>
        </form>
        </div>
    </div>

</body>
</html>
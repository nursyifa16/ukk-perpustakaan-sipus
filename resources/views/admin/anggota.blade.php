<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota | SIPUS</title>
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
        transition: 0.3s; 
        }

        .sidebar a:hover, .sidebar a.active { 
        background: rgba(255, 255, 255, 0.2); 
        color: white; 
        }
        
        
        .main-content { 
        flex: 1; 
        margin-left: 260px; 
        padding: 40px; 
        width: calc(100% - 260px); 
        }

        header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 30px; 
        background: white; 
        padding: 25px 30px; 
        border-radius: 15px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }
        

        .table-container { 
        background: white; 
        border-radius: 15px; 
        overflow: hidden; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }

        table { 
        width: 100%; 
        border-collapse: collapse; 
        }

        th { 
        background-color: #f8faff; 
        padding: 18px 15px; 
        text-align: left; 
        color: #3B4D72; 
        font-size: 13px; 
        text-transform: uppercase; 
        border-bottom: 2px solid #eee; 
        }

        td { 
        padding: 15px; 
        border-bottom: 1px solid #eee; 
        font-size: 14px; 
        color: #555; 
        }

        tr:hover { 
        background-color: #f9fbff; 
        }
        
        
        .btn-tambah { 
        background: #4F628E; 
        color: white; 
        padding: 12px 20px; 
        border: none; 
        border-radius: 8px; 
        cursor: pointer; 
        font-weight: 600; 
        transition: 0.3s; 
        }

        .btn-tambah:hover { 
        background: #3B4D72; 
        transform: translateY(-2px); 
        }

        .btn-edit { 
        color: #6FA8DC; 
        text-decoration: none; 
        margin-right: 15px; 
        font-weight: 600; 
        }

        .btn-hapus { 
        color: #E06666; 
        text-decoration: none;
        font-weight: 600; 
        }


        #modalAnggota { 
        display:none; 
        position: fixed; 
        z-index: 1000; 
        left: 0; top: 0; 
        width: 100%; 
        height: 100%; 
        background-color: rgba(0,0,0,0.5); 
        backdrop-filter: blur(3px); 
        }

        .modal-content { 
        background-color: white; 
        margin: 5% auto; 
        padding: 35px; 
        border-radius: 20px; 
        width: 450px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
        }
        .form-group { 
        margin-bottom: 18px; 
        }
        
        .form-group label { 
        display:block; 
        font-size: 13px; 
        color: #666; 
        margin-bottom: 8px; 
        font-weight: 500; 
        }

        .form-group input { 
        width:100%; padding: 12px;
        border: 1px solid #ddd; 
        border-radius: 8px; 
        outline: none; 
        transition: 0.3s; 
        }

        .form-group input:focus { 
        border-color: #4F628E; 
        box-shadow: 0 0 0 3px rgba(79, 98, 142, 0.1); 
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>SIPUS</h2>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.buku') }}">Data Buku</a>
        <a href="{{ route('admin.anggota') }}" class="active">Data Anggota</a>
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
            <div>
                <h2 style="color: #3B4D72; font-size: 24px;">Data Anggota (Siswa)</h2>
                <p style="color: #999; font-size: 13px; margin-top: 5px;">Kelola data siswa yang terdaftar sebagai anggota perpustakaan.</p>
            </div>
            <button class="btn-tambah" onclick="bukaModal()">+ Tambah Anggota</button>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $a->nis }}</td>
                        <td>{{ $a->nama_siswa }}</td>
                        <td>{{ $a->kelas }}</td>
                        <td>{{ $a->jurusan }}</td>
                        <td>
                            <a href="{{ route('admin.editAnggota', $a->id_siswa) }}" 
                            style="color: #3498db; font-weight: bold;">Edit</a>
                            <a href="{{ route('admin.hapusAnggota', $a->id_siswa) }}" 
                            onclick="return confirm('Data ini mau dihapus permanen, yakin?')"
                            style="color: #e74c3c; text-decoration: none; font-weight: bold; margin-left: 10px;">
                            Hapus
                            </a>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #999;">Belum ada data anggota.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalAnggota" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(3px);">
    <div style="background-color: white; margin: 2% auto; padding: 30px; border-radius: 20px; width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
        <h3 style="margin-bottom: 20px; color: #3B4D72; font-weight: 700;">Tambah Anggota Baru</h3>
        
        <form action="{{ route('admin.anggota.simpan') }}" method="POST" autocomplete="off">
            @csrf

            <input type="text" name="fake_user" style="display:none;">
            <input type="password" name="fake_pass" style="display:none;">

            <div style="margin-bottom: 15px;">
                <label>NIS</label>
                <input type="text" name="nis" required autocomplete="new-password" 
                    style="width:100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                    placeholder="Masukkan NIS Anda">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" required autocomplete="new-password" 
                    style="width:100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                    placeholder="Masukkan nama lengkap">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; font-size: 13px; color: #666; margin-bottom: 5px; font-weight: 600;">Kelas</label>
                <select name="kelas" required style="width:100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: white;">
                    <option value="" disabled selected>-- Pilih Kelas --</option>
                    <option value="X">Kelas X</option>
                    <option value="XI">Kelas XI</option>
                    <option value="XII">Kelas XII</option>
                </select>
            </div>

            <div class="form-group">
                    <label>Jurusan</label>
                    <select name="jurusan" required style="width:100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; background: white;">
                        <option value="" disabled selected>-- Pilih Jurusan --</option>
                        <option value="Sipil">Sipil</option>
                        <option value="Mesin">Mesin</option>
                        <option value="Listrik">Listrik</option>
                        <option value="RPL">Rekayasa Perangkat Lunak</option>
                    </select>
                </div>

            <div style="margin-bottom: 20px;">
                <label>Password Akun</label>
                <input type="password" name="password" required autocomplete="new-password" 
                    style="width:100%; padding: 12px; border: 1px solid #4F628E; border-radius: 8px;" 
                    placeholder="******">
            </div>
            
            <div style="display:flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="tutupModal()" style="background:#f4f4f4; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; font-weight: 600; color: #666;">Batal</button>
                <button type="submit" style="background:#4F628E; color:white; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; font-weight: 600;">Simpan Anggota</button>
            </div>
        </form>
    </div>
</div>
    <script>
        function bukaModal() {
            document.getElementById('modalAnggota').style.display = "block";
        }
        function tutupModal() {
            document.getElementById('modalAnggota').style.display = "none";
        }
        
        window.onclick = function(event) {
            let modal = document.getElementById('modalAnggota');
            if (event.target == modal) {
                tutupModal();
            }
        }
    </script>

</body>
</html>
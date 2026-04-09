<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota | SIPUS</title>
    <style>
        body { 
        font-family: 'Segoe UI', sans-serif; 
        background: #f0f2f5; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 100vh; 
        margin: 0; 
        }

        .card { 
        background: white; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        width: 100%; 
        max-width: 400px; 
        }

        h2 { 
        color: #2c3e50; 
        text-align: center; 
        margin-bottom: 20px; 
        }

        label { 
        display: block; 
        margin-bottom: 5px; 
        font-weight: 600; 
        color: #555; 
        font-size: 14px; 
        }

        input { 
        width: 100%; 
        padding: 12px; 
        margin-bottom: 15px; 
        border: 1.5px solid #dcdde1; 
        border-radius: 8px; 
        box-sizing: border-box; 
        outline: none; 
        transition: 0.3s; 
        }
        
        input:focus { 
        border-color: #3498db; 
        }

        .btn-save { 
        width: 100%; 
        background: #3498db; 
        color: white; 
        border: none; 
        padding: 12px; 
        border-radius: 8px; 
        cursor: pointer; 
        font-weight: bold; 
        font-size: 16px; 
        transition: 0.3s; 
        }

        .btn-save:hover { 
        background: #2980b9; 
        }

        .btn-back { 
        display: block; 
        text-align: center; 
        margin-top: 15px; 
        color: #7f8c8d; 
        text-decoration: none; 
        font-size: 14px; 
        font-weight: 500; 
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Anggota</h2>
    
    <form action="{{ route('admin.updateAnggota', $data->id_siswa) }}" method="POST">
        @csrf <label>Nama Siswa</label>
        <input type="text" name="nama_siswa" value="{{ $data->nama_siswa }}" required>

        <label>NIS</label>
        <input type="text" name="nis" value="{{ $data->nis }}" required>

        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ $data->kelas }}" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan" value="{{ $data->jurusan }}" required>

        <button type="submit" class="btn-save">SIMPAN PERUBAHAN</button>
        <a href="{{ route('admin.anggota') }}" class="btn-back"> Kembali ke Daftar</a>
    </form>
</div>

</body>
</html>
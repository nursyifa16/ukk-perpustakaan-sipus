<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi</title>
    <style>
        body { 
        font-family: sans-serif; 
        padding: 20px; 
        background: #f4f7f6; 
        }

        .card { 
        background: white; 
        padding: 20px; 
        border-radius: 8px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        max-width: 500px; 
        }

        h2 { 
        color: #333;
         }

        .info { 
        margin-bottom: 10px; 
        border-bottom: 1px solid #eee; 
        padding-bottom: 5px; 
        }
    </style>
</head>
<body>
    <div class="card">
    <div style="padding: 20px; font-family: sans-serif;">
    <h2>Detail Transaksi</h2>
    <hr>
    @if($detail)
        <p><strong>Nama Siswa:</strong> {{ $detail->nama_siswa }}</p>
        <p><strong>Judul Buku:</strong> {{ $detail->judul_buku }}</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $detail->tanggal_pinjam }}</p>
        <p><strong>Tanggal Kembali:</strong> {{ $detail->tanggal_kembali }}</p>
        <p><strong>Status:</strong> {{ $detail->status }}</p>
    @else
        <p>Data tidak ditemukan.</p>
    @endif
    
    <div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" 
       style="background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">
        Kembali ke Dashboard
    </a>
    </div>
</div>
</body>
</html>
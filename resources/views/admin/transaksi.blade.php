<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | SIPUS Virtual</title>
    <style>
        body { 
        font-family: 'Segoe UI', Tahoma, sans-serif; 
        background-color: #f4f7f6; 
        margin: 0; padding: 20px; 
        }

        .container { 
        max-width: 1100px; 
        margin: auto; 
        }
        
        .header { 
        margin-bottom: 30px; 
        }

        .header h2 { color: #2c3e50; 
        margin: 0; 
        }

        .header p { 
        color: #7f8c8d; 
        margin: 5px 0; 
        }

        .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(2, 1fr); 
        gap: 20px; 
        margin-bottom: 30px; 
        }

        .stat-card { 
        background: white; 
        padding: 20px; 
        border-radius: 12px; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        border-left: 5px solid #e67e22; 
        }

        .stat-card h4 { 
        margin: 0; 
        color: #7f8c8d; 
        font-size: 14px; 
        text-transform: uppercase; 
        }

        .stat-card p { 
        margin: 10px 0 0; 
        font-size: 28px; 
        font-weight: bold; color: #2c3e50; 
        }

        .card-green { 
        border-left-color: #2ecc71; 
        }

        .table-container { 
        background: white; 
        padding: 25px; 
        border-radius: 12px; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        }

        table { width: 100%; 
        border-collapse: collapse; 
        }

        th { text-align: left; 
        padding: 15px; 
        border-bottom: 2px solid #f0f2f5; 
        color: #7f8c8d; 
        font-size: 13px; 
        text-transform: uppercase; 
        }

        td { 
        padding: 15px; 
        border-bottom: 1px solid #f0f2f5; 
        font-size: 14px; 
        color: #2c3e50; 
        }
        
        .badge { 
        padding: 6px 12px; 
        border-radius: 20px;
        font-size: 12px; 
        font-weight: bold; 
        }

        .badge-pinjam { 
        background: #fff3cd; 
        color: #856404; 
        }

        .badge-kembali { 
        background: #d4edda; 
        color: #155724; 
        }

        .btn-back { 
        display: inline-block; 
        margin-top: 20px; 
        padding: 10px 20px; 
        background: #95a5a6; 
        color: white; 
        text-decoration: none; 
        border-radius: 8px; 
        font-weight: 600; 
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📋 Data Transaksi Buku</h2>
        <p>Daftar riwayat peminjaman dan pengembalian buku siswa.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Masih Dipinjam</h4>
            <p>{{ $data_transaksi->where('status', 'dipinjam')->count() }}</p>
        </div>
        <div class="stat-card card-green">
            <h4>Sudah Kembali</h4>
            <p>{{ $data_transaksi->where('status', 'dikembalikan')->count() }}</p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Siswa</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_transaksi as $key => $t)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><strong>{{ $t->nama_siswa }}</strong></td>
                    <td>{{ $t->judul_buku }}</td>
                    <td>{{ date('d/m/Y', strtotime($t->tanggal_pinjam)) }}</td>
                    <td>
                        <span class="badge {{ $t->status == 'Pinjam' ? 'badge-pinjam' : 'badge-kembali' }}">
                            {{ $t->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <a href="{{ route('admin.dashboard') }}" class="btn-back"> Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
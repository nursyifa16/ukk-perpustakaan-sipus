<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamen';
    protected $primaryKey = 'id_peminjaman';
    public $timestamps = false;
    protected $fillable = [

        'id_peminjaman',
        'id_buku',
        'id_siswa',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];
}

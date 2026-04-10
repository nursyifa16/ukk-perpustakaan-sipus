<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/login-admin');
    }

     public function index()
    {
        $total_buku = DB::table('buku')->count();
        $total_anggota = DB::table('siswa')->count();

        $peminjaman_aktif = DB::table('peminjaman')->where('status', 'dipinjam')->count();

        $transaksi = DB::table('peminjaman')
            ->join('siswa', 'peminjaman.id_siswa', '=', 'siswa.id_siswa')
            ->join('buku', 'peminjaman.id_buku', '=', 'buku.id_buku')
            ->select('peminjaman.*', 'siswa.nama_siswa', 'buku.judul_buku')
            ->get();

        return view('admin.dashboard-admin', compact(
            'total_buku',
            'total_anggota',
            'peminjaman_aktif',
            'transaksi'));
    }

    public function buku()
    {        $data_buku = DB::table('buku')->getDataBuku();

        return view('admin.buku', compact('data_buku'));
    }

    public function anggota()
    {        $anggota = DB::table('siswa')->get();

        return view('admin.anggota', compact('anggota'));
    }

    public function transaksi()
    {
        return view('admin.transaksi', compact('data_transaksi'));
    }
}

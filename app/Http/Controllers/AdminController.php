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
        return view('admin.dashboard-admin', compact('data_buku', 'data_anggota'));
    }

    public function buku()
    {        $data_buku = DB::table('buku')->getDataBuku(); 
        
        return view('admin.buku', compact('data_buku'));
    }

    public function anggota()
    {        $anggota = DDB::table('siswa')->get(); 

        return view('admin.anggota', compact('anggota'));
    }

    public function transaksi() 
    {
        return view('admin.transaksi', compact('data_transaksi'));
    }
}
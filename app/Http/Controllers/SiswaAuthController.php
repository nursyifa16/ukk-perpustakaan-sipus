<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SiswaAuthController extends Controller
{
    //LOGIN SISWA
    public function showLoginSiswa()
    {
        return view('login-siswa');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('siswa')->attempt([
            'nis' => $request->nis,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard-siswa');
        }

        return back()->with('error', 'NIS atau Password salah!');
    }



    public function logout()
    {
        Auth::guard('siswa')->logout();
        return redirect('/login-siswa')->with('success', 'Berhasil logout.');
    }

    // DASHBOARD SISWA
    public function index()
    {
        if (!auth()->guard('siswa')->check()) {
            return redirect('/login-siswa');
        }

        return view('dashboard-siswa', compact('data_buku_perpustakaan'));
    }
}

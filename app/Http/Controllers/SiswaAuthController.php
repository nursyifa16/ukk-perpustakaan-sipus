<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use App\Models\Buku;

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

        if (Auth::guard('siswas')->attempt([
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
        return redirect('/login-siswa') ->with('success', 'Kamu telah berhasil logout.');
    }

    public function index()
    {
        if (!auth()->guard('siswa')->check()) {
            return redirect('/login-siswa');
        }

        $id_siswa = auth()->guard('siswa')->user()->id_siswa;

        $buku = DB::table('buku')->get();

        $pinjaman_saya = DB::table('peminjaman')
            ->join('buku', 'peminjaman.id_buku', '=', 'buku.id_buku')
            ->where('peminjaman.id_siswa', $id_siswa)
            ->where('peminjaman.status', 'dipinjam')
            ->select('peminjaman.*', 'buku.judul_buku', 'buku.pengarang')
            ->get();

        return view('dashboard-siswa', compact('buku', 'pinjaman_saya'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjamen::where('id_peminjaman', $id)->first();

        if ($peminjaman) {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()
            ]);

            $buku = Buku::where('id_buku', $peminjaman->id_buku)->first();
            if ($buku) {
                $buku->increment('stok');
            }
            return redirect()->back()->with('success', 'Buku berhasil dikembalikan!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{

    //logout adnim
    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/login-admin');
    }

    //dashbord admin
    public function index()
    {
        $total_buku = DB::table('bukus')->count();
        $total_anggota = DB::table('siswas')->count();
        $peminjaman_aktif = DB::table('peminjamen')->where('status', 'dipinjam')->count();

        $transaksi = DB::table('peminjamen')
            ->join('siswas', 'peminjamen.id_siswa', '=', 'siswas.id_siswa')
            ->join('buku', 'peminjamen.id_buku', '=', 'buku.id_buku')
            ->select('peminjamen.*', 'siswas.nama_siswa', 'buku.judul_buku')
            ->get();

        return view('admin.dashboard-admin', compact(
            'total_buku',
            'total_anggota',
            'peminjaman_aktif',
            'transaksi'
        ));
    }

    //deatil
    public function detailTransaksi($id)
    {
        $detail = DB::table('peminjaman')
            ->join('siswa', 'peminjaman.id_siswa', '=', 'siswa.id_siswa')
            ->join('buku', 'peminjaman.id_buku', '=', 'buku.id_buku')
            ->select('peminjaman.*', 'siswa.nama_siswa', 'siswa.nis', 'buku.judul_buku')
            ->where('id_peminjaman', $id)
            ->first();

        return view('admin.detail-transaksi', compact('detail'));
    }

    public function destroy($id)
    {
        DB::table('peminjaman')->where('id_peminjaman', $id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil dihapus!');
    }

    //DATA BUKU
    public function buku()
    {
        $data_buku = DB::table('buku')->get();
        return view('admin.buku', compact('data_buku'));
    }

    //simpan buku
    public function simpanBuku(Request $request)
    {
        DB::table('buku')->insert([
            'judul_buku' => $request->judul,
            'pengarang'  => $request->penulis,
            'stok'       => $request->stok,
            'id_kategori'  => 1,
            'penerbit'     => 'Perpustakaan Digital',
            'tahun_terbit' => date('Y'),
        ]);

        return redirect()->back()->with('sukses', 'Buku berhasil disimpan ke database!');
    }

    //edit buku
    public function editBuku($id_buku)
    {
        $buku = \App\Models\Buku::where('id_buku', $id_buku)->firstOrFail();
        return view('admin.edit-buku', compact('buku'));
    }

    //update buku
    public function updateBuku(Request $request, $id_buku)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|numeric',
        ]);

        $buku = \App\Models\Buku::where('id_buku', $id_buku)->firstOrFail();

        $buku->update([
            'judul_buku' => $request->judul,
            'pengarang'  => $request->penulis,
            'stok'       => $request->stok,
        ]);

        return redirect()->route('admin.buku')->with('success', 'Data buku berhasil diupdate!');
    }

    //hapus buku
    public function hapusBuku($id)
    {
        DB::table('buku')->where('id_buku', $id)->delete();
        return redirect()->back()->with('sukses', 'Buku berhasil dihapus!');
    }



    //DATA ANGGOTA
    public function anggota()
    {
        $anggota = DB::table('siswa')->get();
        return view('admin.anggota', compact('anggota'));
    }

    //simpan anggota
    public function simpanAnggota(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
        ]);

        DB::table('siswa')->insert([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.anggota')->with('success', 'Data Berhasil Disimpan!');
    }

    //edit anggota
    public function editAnggota($id)
    {
        $data = DB::table('siswa')->where('id_siswa', $id)->first();
        return view('admin.edit-anggota', compact('data'));
    }

    //update anggota
    public function updateAnggota(Request $request, $id)
    {
        DB::table('siswa')->where('id_siswa', $id)->update([
            'nama_siswa' => $request->nama_siswa,
            'nis'        => $request->nis,
            'kelas'      => $request->kelas,
            'jurusan'    => $request->jurusan,
        ]);

        return redirect()->route('admin.anggota')->with('success', 'Data berhasil diupdate!');
    }

    //hapus anggota
    public function hapusAnggota($id)
    {
        DB::table('siswa')->where('id_siswa', $id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }


    //DATA TRANSAKSI
    public function transaksi()
    {
        $data_transaksi = DB::table('peminjaman')
            ->join('siswa', 'peminjaman.id_siswa', '=', 'siswa.id_siswa')
            ->join('buku', 'peminjaman.id_buku', '=', 'buku.id_buku')
            ->select('peminjaman.*', 'siswa.nama_siswa', 'buku.judul_buku')
            ->get();

        return view('admin.transaksi', compact('data_transaksi'));
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

//landing page
Route::get('/', function () {
    return view('landing');
});

//login dan logout siswa
Route::get('/login-siswa', [SiswaAuthController::class, 'showLoginSiswa'])->name('login.siswa');
Route::post('/login-siswa', [SiswaAuthController::class, 'login'])->name('login.siswa.post');
Route::get('/logout', [SiswaAuthController::class, 'logout'])->name('logout.siswa');

//dashbord admin
Route::get('/dashboard-siswa', [SiswaAuthController::class, 'index'])->name('dashboard.siswa');
Route::get('/pinjam/{id}', [PeminjamanController::class, 'prosesPinjam'])->name('pinjam.buku');
Route::post('/kembalikan/{id}', [SiswaAuthController::class, 'kembalikan']);

//login admin
Route::get('/login-admin', [AuthController::class, 'showLoginAdmin'])->name('login'); 
Route::post('/login-admin', [AuthController::class, 'loginAdmin'])->name('login.post');

//DASHBOARD ADMIN 
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard-admin', [AdminController::class, 'index']); 

    //kelola buku
    Route::get('/admin/buku', [AdminController::class, 'buku'])->name('admin.buku');
    Route::post('/admin/buku/simpan', [AdminController::class, 'simpanBuku'])->name('admin.simpanBuku');
    Route::get('/admin/buku/hapus/{id}', [AdminController::class, 'hapusBuku'])->name('admin.hapusBuku');
    Route::get('/admin/buku/edit/{id}', [AdminController::class, 'editBuku'])->name('admin.editBuku');
    Route::post('/admin/buku/update/{id}', [AdminController::class, 'updateBuku'])->name('admin.updateBuku');

    //data anggota
    Route::get('/admin/anggota', [AdminController::class, 'anggota'])->name('admin.anggota');
    Route::post('/admin/anggota/simpan', [AdminController::class, 'simpanAnggota'])->name('admin.anggota.simpan');
    Route::get('/admin/anggota/hapus/{id}', [AdminController::class, 'hapusAnggota'])->name('admin.hapusAnggota');
    Route::get('/admin/anggota/edit/{id}', [AdminController::class, 'editAnggota'])->name('admin.editAnggota');
    Route::post('/admin/anggota/update/{id}', [AdminController::class, 'updateAnggota'])->name('admin.updateAnggota');

   // Transaksi
    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::get('/admin/transaksi/detail/{id}', [AdminController::class, 'detailTransaksi'])->name('transaksi.detail');
    Route::delete('/admin/transaksi/hapus/{id}', [AdminController::class, 'destroy'])->name('transaksi.destroy');

});

//Logout admin
Route::get('/logout-admin', function () {
    Auth::guard('admin')->logout();
    Session::flush();
    return redirect('/login-admin');
})->name('logout-admin');

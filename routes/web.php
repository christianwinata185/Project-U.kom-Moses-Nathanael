<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Area Guest (orang yang belum login/register)
Route::middleware("guest")->group(function () {
    // Login
    Route::get('/login', [AuthController::class,'loginForm'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login');

    // Register
    Route::get('/register', [AuthController::class,'registerForm'])->name('register');
    Route::post('/register', [AuthController::class,'register'])->name('register');
});

// Area orang yang udah login
Route::middleware('auth')->group(function() {
    // Siswa
    Route::get('/', [SiswaController::class, 'index'])->name('siswa.menu');
    
    Route::get('/pinjam', [SiswaController::class, 'showAvailableBuku'])->name('siswa.pinjam');
    Route::post('/pinjam/{id_buku}', [SiswaController::class, 'pinjamBuku'])->name('siswa.pinjam.proses');
    Route::get('/kembali', [SiswaController::class, 'showBukuDipinjam'])->name('siswa.pengembalian');
    Route::put('/kembali/{id_transaksi}', [SiswaController::class, 'kembalikanBuku'])->name('siswa.pengembalian.proses');

    // Admin
    Route::middleware('role:admin')->group(function(){
        Route::get('/admin', [AdminController::class, 'menu'])->name('admin.index');

        // Buku
        Route::get('/admin/buku', [AdminController::class, 'showDataBuku'])->name('admin.data_buku');
        Route::get('/admin/buku/create', [AdminController::class, 'showFormCreateBuku'])->name('admin.create_buku');
        Route::get('/admin/buku/{id_buku}', [AdminController::class, 'showEditBuku'])->name('admin.edit_buku');
        Route::post('/admin/buku/create', [AdminController::class, 'createBuku'])->name('admin.create_buku');
        Route::put('/admin/buku/{id_buku}/update', [AdminController::class, 'updateBuku'])->name('admin.update_buku');
        Route::delete('/admin/buku/{id_buku}/delete', [AdminController::class, 'deleteBuku'])->name('admin.delete_buku');

        // Anggota
        Route::get('/admin/anggota', [AdminController::class, 'showDataAnggota'])->name('admin.data_anggota');
        Route::get('/admin/anggota/create', [AdminController::class, 'showFormCreateAnggota'])->name('admin.create_anggota');
        Route::get('/admin/anggota/{id_anggota}', [AdminController::class, 'showEditAnggota'])->name('admin.edit_anggota');
        Route::post('/admin/anggota/create', [AdminController::class, 'createAnggota'])->name('admin.create_anggota');
        Route::put('/admin/anggota/{id_anggota}/update', [AdminController::class, 'updateAnggota'])->name('admin.update_anggota');
        Route::delete('/admin/anggota/{id_anggota}/delete', [AdminController::class, 'deleteAnggota'])->name('admin.delete_anggota');

        // Transaksi
        Route::get('/admin/transaksi', [AdminController::class, 'showDataTransaksi'])->name('admin.data_transaksi');
        Route::get('/admin/transaksi/create', [AdminController::class, 'showFormCreateTransaksi'])->name('admin.create_transaksi');
        Route::get('/admin/transaksi/{id_transaksi}', [AdminController::class, 'showEditTransaksi'])->name('admin.edit_transaksi');
        Route::post('/admin/transaksi/create', [AdminController::class, 'createTransaksi'])->name('admin.simpan_transaksi');
        Route::put('/admin/transaksi/{id_transaksi}/update', [AdminController::class, 'updateTransaksi'])->name('admin.update_transaksi');
        Route::put('/admin/transaksi/{id_transaksi}/kembali', [AdminController::class, 'kembalikanBuku'])->name('admin.kembalikan_buku');
        Route::delete('/admin/transaksi/{id_transaksi}/delete', [AdminController::class, 'deleteTransaksi'])->name('admin.hapus_transaksi');
    });
});

// Area bebas
Route::get('/logout', function(){
    return redirect()->back();
});
Route::delete('/logout', [AuthController::class,'logout'])->name('logout');
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Petugas\AnggotaController;
use App\Http\Controllers\Petugas\BukuController;
use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\DendaController;
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Petugas\ProfilController;
use App\Http\Controllers\Petugas\RekapController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'tampilkanLogin'])->name('login');
Route::post('/login', [LoginController::class, 'prosesLogin'])
    ->name('prosesLogin')
    ->middleware('throttle:10,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('petugas')
    ->middleware(['auth', 'cekRole'])
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
        Route::post('/buku', [BukuController::class, 'simpan'])->name('buku.simpan');
        Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [BukuController::class, 'hapus'])->name('buku.hapus');

        Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::post('/anggota', [AnggotaController::class, 'simpan'])->name('anggota.simpan');
        Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');
        Route::delete('/anggota/{id}', [AnggotaController::class, 'hapus'])->name('anggota.hapus');

        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman', [PeminjamanController::class, 'prosesPinjam'])->name('peminjaman.proses');

        Route::get('/kembali', [PeminjamanController::class, 'tampilkanKembali'])->name('kembali.index');
        Route::post('/kembali', [PeminjamanController::class, 'prosesKembali'])->name('kembali.proses');

        Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
        Route::post('/denda/{id}/lunas', [DendaController::class, 'tandaiLunas'])->name('denda.lunas');

        Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
        Route::get('/rekap/export', [RekapController::class, 'exportCsv'])->name('rekap.export');

        Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });

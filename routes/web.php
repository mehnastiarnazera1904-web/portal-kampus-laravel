<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengumumanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/', [AuthController::class, 'login']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/masuk-mahasiswa', [AuthController::class, 'masukMahasiswa'])->name('masuk.mahasiswa');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Sidebar Mahasiswa (harus sebelum resource 'pengumuman')
    Route::get('/pengumuman/riwayat-saya', [PengumumanController::class, 'riwayatSaya'])->name('pengumuman.riwayat');
    Route::get('/pengumuman/tersimpan', [PengumumanController::class, 'tersimpan'])->name('pengumuman.tersimpan');
    Route::get('/pengumuman/profil', [PengumumanController::class, 'profil'])->name('pengumuman.profil');
    Route::get('/pengumuman/kalender-akademik', [PengumumanController::class, 'kalenderAkademik'])->name('pengumuman.kalender-akademik');
    Route::get('/pengumuman/layanan-kemahasiswaan', [PengumumanController::class, 'layananKemahasiswaan'])->name('pengumuman.layanan');
    Route::get('/pengumuman/pusat-bantuan', [PengumumanController::class, 'pusatBantuan'])->name('pengumuman.bantuan');

    // Halaman Khusus Admin: Tambah Berita, Kategori, Profil Admin & Verifikasi Pembayaran
    Route::get('/pengumuman/tambah-berita', [PengumumanController::class, 'tambahBerita'])->name('pengumuman.tambah-berita');
    Route::get('/pengumuman/profil-admin', [PengumumanController::class, 'profilAdmin'])->name('pengumuman.profil-admin');
    Route::get('/pengumuman/verifikasi-pembayaran', [PengumumanController::class, 'verifikasiPembayaran'])->name('pengumuman.verifikasi-pembayaran');

    Route::resource('pengumuman', PengumumanController::class)->except(['create', 'edit']);
    Route::post('/pengumuman/{pengumuman}/daftar', [PengumumanController::class, 'daftar'])->name('pengumuman.daftar');

    // Fitur Mahasiswa & Kalender
    Route::post('/pengumuman/{pengumuman}/bookmark', [PengumumanController::class, 'toggleBookmark'])->name('pengumuman.bookmark');
    Route::post('/pengumuman/{pengumuman}/apresiasi', [PengumumanController::class, 'toggleApresiasi'])->name('pengumuman.apresiasi');
    Route::get('/pengumuman/{pengumuman}/kalender', [PengumumanController::class, 'downloadKalender'])->name('pengumuman.kalender');

    // Fitur Admin: Kategori, Export CSV, Pembayaran & Status Kehadiran Peserta
    Route::post('/kategori', [PengumumanController::class, 'storeKategori'])->name('kategori.store');
    Route::delete('/kategori/{kategori}', [PengumumanController::class, 'destroyKategori'])->name('kategori.destroy');
    Route::get('/pengumuman/{pengumuman}/export-peserta', [PengumumanController::class, 'exportPeserta'])->name('pengumuman.export');
    Route::patch('/pendaftaran/{pendaftaran}/status', [PengumumanController::class, 'updateStatusPeserta'])->name('pendaftaran.status');
    Route::patch('/pendaftaran/{pendaftaran}/pembayaran', [PengumumanController::class, 'updateStatusPembayaran'])->name('pendaftaran.pembayaran');
});
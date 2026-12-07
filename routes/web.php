<?php

use Illuminate\Support\Facades\Route;

use App\Models\BeritaSekolah;
use App\Models\Galeri;

use App\Http\Controllers\BeritaSekolahController;
use App\Http\Controllers\LayananAdministrasiController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLayananController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminProfilController;
use App\Http\Controllers\AdminGaleriController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminAkunController;


// ========================================
// HALAMAN PENGUNJUNG
// ========================================

// Beranda
Route::get('/', function () {
    $beritaTerbaru = BeritaSekolah::where('status', 'terbit')
        ->orderByDesc('tanggal_publikasi')
        ->orderByDesc('created_at')
        ->limit(3)
        ->get();

    return view('beranda', compact('beritaTerbaru'));
})->name('beranda');


// Profil Sekolah Publik
Route::get('/profil', function () {
    return view('profil');
})->name('profil');


// Layanan Administrasi
Route::get('/layanan', [LayananAdministrasiController::class, 'index'])
    ->name('layanan.index');


// Detail Layanan
Route::get('/layanan/{slug}', [LayananAdministrasiController::class, 'show'])
    ->name('layanan.show');


// Galeri Sekolah Publik
Route::get('/galeri', function () {
    $galeris = Galeri::where('aktif', true)
        ->orderByDesc('tanggal_kegiatan')
        ->orderByDesc('created_at')
        ->paginate(12);

    return view('galeri.index', compact('galeris'));
})->name('galeri.index');


// Detail Berita Sekolah
Route::get('/berita/{slug}', [BeritaSekolahController::class, 'show'])
    ->name('berita.show');


// Tentang
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');


// ========================================
// AUTENTIKASI ADMIN
// ========================================

// Menampilkan halaman login
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');


// Memproses login
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');


// Memproses logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// ========================================
// ROUTE ADMIN SIMPEL
// ========================================

Route::middleware('admin')->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');


    // CRUD Layanan Administrasi
    Route::resource('/layanan', AdminLayananController::class)
        ->except(['show'])
        ->names('admin.layanan');


    // CRUD Berita Sekolah
    Route::resource('/berita', AdminBeritaController::class)
        ->except(['show'])
        ->names('admin.berita');


    // CRUD Profil Sekolah
    Route::resource('/profil', AdminProfilController::class)
        ->except(['show'])
        ->names('admin.profil');


    // CRUD Galeri Sekolah
    Route::resource('/galeri', AdminGaleriController::class)
        ->except(['show'])
        ->names('admin.galeri');


    // Cetak Laporan Galeri PDF
    Route::get('/laporan/galeri', [AdminLaporanController::class, 'galeri'])
        ->name('admin.laporan.galeri');


    // CRUD Akun Administrator
    Route::resource('/akun', AdminAkunController::class)
        ->except(['show'])
        ->names('admin.akun');

});

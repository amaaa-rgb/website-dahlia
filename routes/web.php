<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GaleriController;

// HALAMAN WEBSITE
Route::get('/', [HalamanController::class, 'home'])->name('home');

Route::get('/produk', [HalamanController::class, 'produk'])
    ->name('produk');

Route::get('/tentang-kami', [HalamanController::class, 'about'])
    ->name('about');

Route::get('/kontak', [HalamanController::class, 'kontak'])
    ->name('kontak');

Route::get('/produk/{id}', [HalamanController::class, 'detailProduk'])
    ->name('produk.detail');

// ARTIKEL WEBSITE
Route::get('/artikel', [HalamanController::class, 'artikel'])
    ->name('artikel');

// GALERI WEBSITE
Route::get('/galeri', [HalamanController::class, 'galeri'])
    ->name('galeri');

// LOGIN
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

// ADMIN
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('home');

    // LAPORAN PDF PRODUK
    Route::get('/produk/laporan/pdf', [ProdukController::class, 'laporanPDF'])
        ->name('produk.laporan');

    // CRUD PRODUK
    Route::resource('produk', ProdukController::class)
        ->except(['show']);

    // CRUD ARTIKEL
    Route::resource('artikel', ArtikelController::class)
        ->except(['show']);

    // CRUD PROFIL
    Route::resource('profil', ProfilController::class)
        ->except(['show']);

    // CRUD GALERI
    Route::resource('galeri', GaleriController::class)
        ->except(['show']);
});

// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
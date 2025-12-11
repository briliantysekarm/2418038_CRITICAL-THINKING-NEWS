<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'viewLandingPage'])->name('landing-page');

Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::get('/register', [AuthController::class, 'viewRegister'])->name('register');
Route::post('/auth-login', [AuthController::class, 'login'])->name('auth-login');
Route::post('/auth-register', [AuthController::class, 'register'])->name('auth-register');
Route::get('/auth-logout', [AuthController::class, 'logout'])->name('auth-logout');

Route::group([
    'middleware' => 'checkLogin',
], function () {
    Route::get('/adminsite/dashboard', [DashboardController::class, 'viewDashboard'])->name('dashboard');
    Route::get('/adminsite/berita', [DashboardController::class, 'viewBerita'])->name('news-dashboard');
    Route::get('/adminsite/tambah-berita', [DashboardController::class, 'viewTambahBerita'])->name('add-news');
    Route::get('/adminsite/edit-berita/{id}', [DashboardController::class, 'viewEditBerita'])->name('edit-news');
    Route::get('/adminsite/pengguna', [DashboardController::class, 'viewPengguna'])->name('user-dashboard');
    Route::get('/adminsite/tambah-pengguna', [DashboardController::class, 'viewTambahPengguna'])->name('add-user');
    Route::get('/adminsite/edit-pengguna/{id}', [DashboardController::class, 'viewEditPengguna'])->name('edit-user');
    Route::get('/adminsite/kategori', [DashboardController::class, 'viewKategori'])->name('category-dashboard');
    Route::get('/adminsite/tambah-kategori', [DashboardController::class, 'viewTambahKategori'])->name('add-category');
    Route::get('/adminsite/edit-kategori/{id}', [DashboardController::class, 'viewEditKategori'])->name('edit-category');

    Route::post('/adminsite/kategori', [KategoriController::class, 'create'])->name('add-data-category');
    Route::put('/adminsite/kategori/{id}', [KategoriController::class, 'update'])->name('update-data-category');
    Route::delete('/adminsite/kategori/{id}', [KategoriController::class, 'delete'])->name('delete-data-category');
    Route::get('/category/export-pdf', [KategoriController::class, 'exportPdf'])->name('export-category-pdf');

    Route::post('/adminsite/pengguna', [PenggunaController::class, 'create'])->name('add-data-user');
    Route::put('/adminsite/pengguna/{id}', [PenggunaController::class, 'update'])->name('update-data-user');
    Route::delete('/adminsite/pengguna/{id}', [PenggunaController::class, 'delete'])->name('delete-data-user');

    Route::post('/adminsite/berita', [BeritaController::class, 'create'])->name('add-data-news');
    Route::post('/adminsite/berita/{id}', [BeritaController::class, 'update'])->name('update-data-news');
    Route::delete('/adminsite/berita/{id}', [BeritaController::class, 'delete'])->name('delete-data-news');
    Route::get('/news/export-pdf', [BeritaController::class, 'exportPdf'])->name('export-news-pdf');
});

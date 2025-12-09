<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [BeritaController::class, 'index'])->name('home');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/lupa-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-sandi', [AuthController::class, 'forgotPassword'])->name('password.email');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

    // News Comment
    Route::post('/berita/{id}/komentar', [BeritaController::class, 'storeComment'])->name('berita.comment.store');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/berita', [AdminController::class, 'beritaIndex'])->name('admin.berita.index');
    Route::post('/berita', [AdminController::class, 'beritaStore'])->name('admin.berita.store');
    Route::put('/berita/{id}', [AdminController::class, 'beritaUpdate'])->name('admin.berita.update');
    Route::delete('/berita/{id}', [AdminController::class, 'beritaDestroy'])->name('admin.berita.destroy');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('/cetak-berita', [AdminController::class, 'cetakBerita'])->name('admin.cetak-berita');
});

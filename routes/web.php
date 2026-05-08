<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuWarungController;

// Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Grup Rute Tamu (Hanya bisa diakses jika BELUM login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'processRegister']);
    
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin']);
});

// Grup Rute Staf (Hanya bisa diakses jika SUDAH login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Rute CRUD khusus untuk aksi Create, Edit, Update, Delete
    Route::resource('menu-warung', MenuWarungController::class)->except(['index', 'show']);
});

// Rute Publik (Read Only - Bisa diakses siapa saja)
Route::resource('menu-warung', MenuWarungController::class)->only(['index', 'show']);
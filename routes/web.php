<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DiseaseController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Bisa diakses siapa saja)
Route::get('/', function () {
    return view('welcome');
});

// Rute Autentikasi (Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute yang membutuhkan Login (Bisa Admin atau Guest)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Fitur Utama AI Scanner
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan', [ScanController::class, 'analyze'])->name('scan.analyze');
});

// Rute KHUSUS Admin (CRUD Penyakit)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('diseases', DiseaseController::class);
});
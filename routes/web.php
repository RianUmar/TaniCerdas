<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DiseaseController;
use App\Http\Controllers\Admin\EducationArticleController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\EducationController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Edukasi (publik, tidak perlu login)
Route::get('/edukasi', [EducationController::class, 'index'])->name('education.index');
Route::get('/edukasi/{article}', [EducationController::class, 'show'])->name('education.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute yang membutuhkan Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan', [ScanController::class, 'analyze'])->name('scan.analyze');
});

// Rute KHUSUS Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('diseases', DiseaseController::class);
    Route::resource('education', EducationArticleController::class);
});

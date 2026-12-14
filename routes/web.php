<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BucketController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\FileController;

// Landing page
Route::view('/', 'landing')->name('landing');
Route::view('/beranda', 'landing')->name('beranda');

// Login dan register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Halaman setelah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [BucketController::class, 'index'])->name('dashboard');

    Route::prefix('buckets')->name('buckets.')->group(function () {
        Route::post('/', [BucketController::class, 'store'])->name('store');
        Route::get('/{bucket}', [BucketController::class, 'show'])->name('show');
        Route::put('/{bucket}', [BucketController::class, 'update'])->name('update');
        Route::delete('/{bucket}', [BucketController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('folders')->name('folders.')->group(function () {
        Route::post('/', [FolderController::class, 'store'])->name('store');
        Route::put('/{folder}', [FolderController::class, 'update'])->name('update');
        Route::delete('/{folder}', [FolderController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('files')->name('files.')->group(function () {
        Route::get('/search', [FileController::class, 'search'])->name('search');
        Route::post('/upload', [FileController::class, 'store'])->name('upload');
        Route::get('/{file}/download', [FileController::class, 'download'])->name('download');
        Route::put('/{file}', [FileController::class, 'update'])->name('update');
        Route::delete('/{file}', [FileController::class, 'destroy'])->name('destroy');
    });
});
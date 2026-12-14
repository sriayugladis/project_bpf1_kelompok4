<?php

use App\Http\Controllers\AdminModulController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->middleware('auth')->name('pendaftaran');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->middleware('auth')->name('pendaftaran.store');

Route::get('/modul', [ModulController::class, 'index'])->name('modul');
Route::get('/modul/{modul}', [ModulController::class, 'show'])->name('modul.show');

// Kelola modul lewat website (khusus admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('modul', AdminModulController::class)->except('show');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
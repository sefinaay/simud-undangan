<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UndanganController;

// Guest Routes (accessible when not logged in)
Route::middleware('guest')->group(function () {
    // Redirect root to login
    Route::get('/', function () {
        return redirect('/login');
    });

    // Login routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Register route
    Route::post('/register', [RegisterController::class, 'register'])->name('register');
});

// Authenticated Routes (require login)
Route::middleware('auth')->group(function () {
    // Logout Route
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard - Default route after login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Undangan Routes
    Route::get('/undangan', [UndanganController::class, 'index'])->name('undangan.index');
    Route::get('/undangan/create', [UndanganController::class, 'create'])->name('undangan.create');
    Route::post('/undangan/preview', [UndanganController::class, 'preview'])->name('undangan.preview');
    Route::post('/undangan', [UndanganController::class, 'store'])->name('undangan.store');
    Route::post('/undangan/{id}/kirim', [UndanganController::class, 'kirim'])->name('undangan.kirim');
    Route::delete('/undangan/{id}', [UndanganController::class, 'destroy'])->name('undangan.destroy');
});
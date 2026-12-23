<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman utama bawaan
Route::get('/', function () {
    return view('welcome');
});

// Route Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Dashboard (dilindungi session manual)
Route::get('/dashboard', function () {
    if (!session('user_id')) {
        return redirect()->route('login');
    }

    return view('dashboard');
})->name('dashboard');
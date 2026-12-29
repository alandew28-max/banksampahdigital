<?php

use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NasabahController;
use App\Models\ProfilNasabah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::resource('nasabah', NasabahController::class);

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

// Route Dashboard (dilindungi session manual + kirim data nasabah)
Route::get('/dashboard', function (Request $request) {
    if (!session('user_id')) {
        return redirect()->route('login');
    }

    $query = ProfilNasabah::query();

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('nama_nasabah', 'like', '%' . $request->search . '%')
              ->orWhere('alamat', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('status')) {
        $query->where('status_nasabah', $request->status);
    }

    $nasabah = $query->orderBy('id_nasabah', 'asc')->get();

    return view('dashboard', compact('nasabah'));
})->name('dashboard');

Route::resource('jenis-sampah', JenisSampahController::class)->except(['create', 'show', 'edit']);
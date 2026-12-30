<?php

use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\TransaksiSetoranController;
use App\Models\ProfilNasabah;
use App\Models\TransaksiSetoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;


Route::resource('nasabah', NasabahController::class)->except(['create', 'show', 'edit']);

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

// Route Dashboard (dilindungi session manual + kirim ringkasan & riwayat setoran)
Route::get('/dashboard', function () {
    if (!session('user_id')) {
        return redirect()->route('login');
    }

    $totalNasabah = ProfilNasabah::count();
    $totalSaldo = ProfilNasabah::sum('total_saldo');

    $totalBerat = 0;
    $totalTransaksi = 0;
    $beratPlastik = 0;
    $beratKertas = 0;
    $beratLogam = 0;
    $beratKaca = 0;
    $riwayatSetoran = collect();

    if (Schema::hasTable('trs_setoran') && Schema::hasTable('mst_jenis_sampah')) {
        $semuaSetoran = TransaksiSetoran::with(['nasabah', 'jenisSampah'])->orderBy('id', 'desc')->get();
        $totalBerat = $semuaSetoran->sum('berat');
        $totalTransaksi = $semuaSetoran->count();
        $riwayatSetoran = $semuaSetoran->take(5);

        foreach ($semuaSetoran as $trx) {
            $kategori = strtolower($trx->jenisSampah->kategori ?? '');
            if ($kategori === 'plastik') {
                $beratPlastik += (float) $trx->berat;
            } elseif ($kategori === 'kertas') {
                $beratKertas += (float) $trx->berat;
            } elseif ($kategori === 'logam') {
                $beratLogam += (float) $trx->berat;
            } elseif ($kategori === 'kaca') {
                $beratKaca += (float) $trx->berat;
            }
        }
    }

    return view('dashboard', compact(
        'totalNasabah',
        'totalSaldo',
        'totalBerat',
        'totalTransaksi',
        'beratPlastik',
        'beratKertas',
        'beratLogam',
        'beratKaca',
        'riwayatSetoran'
    ));
})->name('dashboard');

Route::resource('jenis-sampah', JenisSampahController::class)->except(['create', 'show', 'edit']);
Route::resource('transaksi-setoran', TransaksiSetoranController::class)->only(['index', 'store', 'destroy']);
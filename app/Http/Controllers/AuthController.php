<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfilNasabah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan form registrasi akun (VIEW)
     */
    public function showRegister()
    {
        // Jika pengguna sudah memiliki sesi login aktif, langsung alihkan ke halaman dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }
        return view('register');
    }

    /**
     * Memproses data formulir registrasi & menyimpan ke database (CREATE)
     */
    public function processRegister(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'password_confirmation' => 'required',
        ]);

        // 2. Cek kesesuaian kata sandi dan konfirmasi kata sandi (Case-Sensitive)
        if ($request->password !== $request->password_confirmation) {
            return back()->withErrors([
                'password_confirmation' => 'Konfirmasi kata sandi tidak cocok!'
            ])->withInput();
        }

        DB::transaction(function () use ($request) {
            // 3. Simpan ke tabel users
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = $request->password;
            $user->save();

            // 4. Otomatis simpan juga ke tabel profil_nasabah
            ProfilNasabah::create([
                'nama_nasabah'   => $request->name,
                'alamat'         => $request->alamat ?? '-',
                'no_hp'          => $request->no_hp ?? '-',
                'status_nasabah' => 'Mahasiswa',
                'total_saldo'    => 0,
            ]);
        });

        // 5. Arahkan ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan masuk dengan akun kalian.');
    }

    /**
     * Menampilkan form login
     */
    public function showLogin()
    {
        // Jika sudah ada session login aktif, langsung arahkan ke dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }
        return view('login');
    }

    /**
     * Memproses autentikasi login pengguna
     */
    public function processLogin(Request $request)
    {
        // 1. Validasi input form login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::findByEmail($request->email);

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id'   => $user->id,
                'user_name' => $user->name,
            ]);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Alamat Email atau kata sandi salah!'])->withInput();
    }

    /**
     * Memproses logout pengguna
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'user_name', 'user_role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil keluar.');
    }
}

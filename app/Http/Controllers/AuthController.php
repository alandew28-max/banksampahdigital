<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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
            'name' => 'required|string|max:255',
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

        // 3. Simpan ke database menggunakan Model (password otomatis di-hash oleh cast di Model User)
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();

        // 4. Arahkan ke halaman login dengan pesan sukses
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

        // 2. Cari data user di database memanggil method manual findByEmail dari Model User
        $user = User::findByEmail($request->email);

        // 3. Cek apakah user ditemukan DAN password cocok (verifikasi hash)
        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return redirect('/dashboard');
        }

        // 4. Jika gagal, kembalikan ke halaman login beserta pesan error
        return back()->with('error', 'Alamat Email atau kata sandi salah!')->withInput($request->only('email'));
    }

    /**
     * Memproses logout pengguna
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'user_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil keluar.');
    }
}

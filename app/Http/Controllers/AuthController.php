<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     * Jika user sudah login, redirect otomatis ke dashboard.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Memproses permintaan login dari user.
     * 1. Validasi input username & password
     * 2. Coba autentikasi menggunakan Auth::attempt
     * 3. Regenerasi session ID untuk keamanan (Session Fixation)
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Percobaan Login
        // boolean('remember') akan mengaktifkan fitur "Remember Me"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    /**
     * Proses logout user.
     * Menghapus sesi dan token CSRF untuk keamanan.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        // Invalidasi session saat ini
        $request->session()->invalidate();
        // Regenerasi CSRF token baru
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

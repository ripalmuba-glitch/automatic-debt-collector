<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Menangani proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            // Gunakan 'email' jika Anda menggunakan kolom email sebagai username
            'username' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba autentikasi menggunakan kolom 'email' (atau ganti jika Anda menggunakan kolom 'username' custom)
        if (Auth::attempt(['email' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Jika autentikasi gagal
        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }
}

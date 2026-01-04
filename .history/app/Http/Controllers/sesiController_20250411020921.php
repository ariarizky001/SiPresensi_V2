<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class sesiController extends Controller
{
    // Tampilkan halaman login
    public function index(Request $request)
{
    // Cek kalau user sudah login, langsung redirect ke dashboard sesuai role
    if (Auth::check()) {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role === 'admin' ? 'admin' : 'user');
        }
    }

    // Tambahkan header agar browser tidak menyimpan cache halaman login
    return response()
        ->view('auth.login')
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
}
    // Proses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        // Ambil data login
        $credentials = $request->only('email', 'password');

        // Proses autentikasi
        if (Auth::attempt($credentials)) {
            // Regenerate session
            $request->session()->regenerate();

            // Ambil role user
            $role = Auth::user()->role;

            // Arahkan ke dashboard sesuai role
            if ($role === 'admin') {
                return redirect()->intended('/admin');
            } elseif ($role === 'user') {
                return redirect()->intended('/user');
            }

            // Kalau role tidak dikenali, logout dan redirect ke login
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Role tidak dikenali.']);
        }

        // Gagal login
        return redirect()->back()
            ->withErrors(['email' => 'Username dan password salah'])
            ->withInput();
    }

    // Logout user
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

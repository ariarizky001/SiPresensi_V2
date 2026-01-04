<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class sesiController extends Controller
{
    // Tampilkan halaman login
    public function index()
    {
        return view('auth.login');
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

        // Cek kredensial
        $infologin = $request->only('email', 'password');

        if (Auth::attempt($infologin)) {
            // Regenerate session untuk keamanan
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju (default /admin)
            return redirect()->intended('/admin');
        }

        // Gagal login
        return redirect()->back()
            ->withErrors(['email' => 'Username dan password salah'])
            ->withInput();
    }

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
     /**
     * showLoginForm() — Tampilkan halaman login
     * GET /login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }
 
    /**
     * login() — Proses autentikasi user
     * POST /login
     */
    public function login(Request $request)
    {
        // 1. Validasi input — konsisten dengan pola validasi di Bab 5
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);
 
        // 2. Coba autentikasi — Auth::attempt() otomatis
        //    mencocokkan password dengan hash di database
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // 3. Regenerasi session ID untuk mencegah Session Fixation
            $request->session()->regenerate();
 
            return redirect()->intended(route('dashboard'));
        }
 
        // 4. Autentikasi gagal — kembali ke form dengan error
        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }
 
    /**
     * logout() — Keluar dari sistem
     * POST /logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
 
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('login');
    }
}

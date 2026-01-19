<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginPemilikController extends Controller
{
    public function index()
    {
        return view('loginpemilik.index', [
            'title' => 'Login Pemilik Kos',
            'active' => 'login-pemilik',
        ]);
    }

    public function authenticate(Request $request)
    {
        // ✅ VALIDASI INPUT
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:4'],
        ]);

        // ✅ COBA LOGIN
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 🔐 HANYA PEMILIK
            if (auth()->user()->is_pemilik) {
                return redirect()->intended('/pemilik');
            }

            // ❌ BUKAN PEMILIK → LOGOUT
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->with('loginError', 'Akun ini bukan pemilik kos.');
        }

        return back()->with('loginError', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('/');
    }
}

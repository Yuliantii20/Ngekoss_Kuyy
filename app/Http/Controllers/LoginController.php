<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login
        if (Auth::attempt($credentials)) {
            // WAJIB: regenerate session agar tidak 419
            $request->session()->regenerate();

            $user = Auth::user();

            // Pemilik kos
            if ($user->is_pemilik) {
                return redirect()->intended('/dashboard-pemilik');
            }

            // Admin
            if ($user->is_admin) {
                return redirect()->intended('/dashboard');
            }

            // Pencari kos (default)
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Bersihkan session (WAJIB)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

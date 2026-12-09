<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            return match ($role) {
                'admin'     => redirect()->route('admin.dashboard'),
                'dosen'     => redirect()->route('dosen.dashboard'),
                'orang_tua' => redirect()->route('ortu.dashboard'),
                'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
                default     => redirect('/login'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
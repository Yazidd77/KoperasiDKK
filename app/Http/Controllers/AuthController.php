<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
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

            // --- PERBAIKAN: HAPUS 'intended()' ---
            // Kita paksa redirect langsung ke rute tujuannya (Redirect Mutlak)
            
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } 
            elseif ($role === 'verifikator') {
                return redirect()->route('verifikator.dashboard');
            }

            // Default untuk Anggota
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
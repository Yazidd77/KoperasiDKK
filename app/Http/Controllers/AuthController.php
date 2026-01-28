<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 1. CEK STATUS AKTIF/TIDAK
            if ($user->status === 'inactive') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi admin.',
                ])->onlyInput('email');
            }

            // 2. CEK ROLE ADMIN (Prioritas Tinggi)
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // 3. CEK ROLE VERIFIKATOR (Prioritas Tinggi)
            if ($user->role === 'verifikator') {
                return redirect()->route('verifikator.dashboard');
            }

            // 4. CEK SETUP PROFILE (Khusus Anggota/User)
            // Kode ini ditaruh SETELAH admin/verifikator agar admin tidak dipaksa isi profil
            if ($user->status_akun === 'new' || !$user->profile) {
                return redirect()->route('profile.setup');
            }
            
            // 5. DEFAULT (ANGGOTA / USER)
            // Jika role = 'anggota' ATAU role = 'user', akan masuk kesini.
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showActivationForm($token): RedirectResponse
    {
        // Logout dulu jika ada sesi nyangkut
        if (Auth::check()) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        $user = User::where('activation_token', $token)
                    ->where('status_akun', 'new')
                    ->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Link aktivasi tidak valid atau akun sudah aktif. Silakan login manual.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route('profile.setup');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAnggota
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek User Login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // 2. IZINKAN JIKA ROLE = 'anggota' ATAU 'user'
        // (Ini perbaikan utamanya)
        if ($user->role === 'anggota' || $user->role === 'user') {
            return $next($request);
        }

        // 3. Jika bukan anggota/user, lempar sesuai role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        
        if ($user->role === 'verifikator') {
            return redirect()->route('verifikator.dashboard');
        }

        // 4. Fallback ke login
        return redirect('/login');
    }
}
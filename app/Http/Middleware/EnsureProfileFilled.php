<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileFilled
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. Admin (Superuser) boleh lewat tanpa profil
        if ($user->role === 'admin') {
            return $next($request);
        }

        // 2. Jangan cek jika user sedang membuka halaman setup (biar gak looping)
        if ($request->routeIs('profile.setup') || $request->routeIs('profile.store')) {
            return $next($request);
        }

        // 3. LOGIKA PENGECEKAN (Berlaku untuk User BIASA & VERIFIKATOR)
        // Cek apakah profil ada? ATAU apakah alamat masih kosong?
        if ( ! $user->profile || empty($user->profile->alamat) || $user->profile->alamat === '-') {
            
            // Jika kosong, tendang ke halaman setup
            return redirect()->route('profile.setup');
        }

        // Jika semua aman, silakan lanjut
        return $next($request);
    }
}
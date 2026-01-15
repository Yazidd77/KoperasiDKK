<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckVerifikatorProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // LOGIKA BARU: Cek kolom is_setup_completed
        // Jika dia Verifikator DAN belum setup (false)
        if ($user && $user->role == 'verifikator' && !$user->is_setup_completed) {
            
            return redirect()->route('verifikator.setup')
                ->with('error', 'Demi keamanan, silakan aktivasi akun Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
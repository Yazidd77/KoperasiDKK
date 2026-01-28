<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth; // <--- JANGAN LUPA INI!

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Alias Middleware (Yang sudah kamu buat sebelumnya)
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
            'is_verifikator' => \App\Http\Middleware\IsVerifikator::class,
            'check.profile' => \App\Http\Middleware\EnsureProfileFilled::class,
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
            'is_anggota' => \App\Http\Middleware\IsAnggota::class,
        ]);

        // 2. SOLUSI ERROR REDIRECT LOOP (Laravel 11)
        // Fungsi ini menggantikan file RedirectIfAuthenticated yang hilang.
        $middleware->redirectUsersTo(function () {
$role = Auth::user()->role;

            if ($role === 'admin') {
                return route('admin.dashboard');
            } elseif ($role === 'verifikator') {
                return route('verifikator.dashboard');
            } 
            
            // IZINKAN 'user' MASUK KE DASHBOARD ANGGOTA
            elseif ($role === 'anggota' || $role === 'user') {
                return route('dashboard');
            }

            return route('dashboard');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
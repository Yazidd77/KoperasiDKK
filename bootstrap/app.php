<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Alias Middleware (Kodingan asli kamu)
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
            'is_verifikator' => \App\Http\Middleware\IsVerifikator::class,
            'check.profile' => \App\Http\Middleware\EnsureProfileFilled::class,
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
        ]);

        // 2. TAMBAHAN BARU: Anti-Back History
        // Perintah ini memasukkan middleware PreventBackHistory ke dalam grup 'web'.
        // Artinya: Semua halaman website akan dilarang disimpan di cache browser.
        $middleware->appendToGroup('web', \App\Http\Middleware\PreventBackHistory::class);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
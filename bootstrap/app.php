<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Send unauthenticated GTR participants to the runner login page.
        $middleware->redirectGuestsTo(fn (Request $request) => route('gtr.login'));

        // Alias middleware untuk modul race-timing (API admin only).
        $middleware->alias([
            'api.admin' => \App\Http\Middleware\EnsureApiAdmin::class,
            'api.role' => \App\Http\Middleware\EnsureApiRole::class,
            'runner.locale' => \App\Http\Middleware\SetRunnerLocale::class,
        ]);

        // Cookie bahasa Runger App ditulis dari JS (tombol ID/EN), jadi tidak dienkripsi.
        $middleware->encryptCookies(except: ['runger_lang']);

        // API timing: simpan BIB persis seperti diketik/discan (audit); normalisasi di App\Support\Bib.
        $middleware->trimStrings(except: [fn (Request $request) => $request->is('api/timing/*')]);
        $middleware->convertEmptyStringsToNull(except: [fn (Request $request) => $request->is('api/timing/*')]);

        // Rate limit semua request web.
        $middleware->appendToGroup('web', 'throttle:web');

        // Midtrans webhook must skip CSRF verification.
        $middleware->validateCsrfTokens(except: [
            'api/midtrans/notification',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();

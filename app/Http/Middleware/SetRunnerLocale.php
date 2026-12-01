<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

/** Bahasa Runger App (id/en) dari cookie `runger_lang` yang diset tombol pengaturan. */
class SetRunnerLocale
{
    public function handle(Request $request, Closure $next)
    {
        $lang = $request->cookie('runger_lang');
        if (in_array($lang, ['id', 'en'], true)) {
            app()->setLocale($lang);
        }
        Carbon::setLocale(app()->getLocale());

        return $next($request);
    }
}

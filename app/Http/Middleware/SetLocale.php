<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Cookie එකෙනුත් session එකෙනුත් locale ගන්නවා
        $locale = $request->session()->get('locale')
                ?? $request->cookie('locale')
                ?? config('app.locale', 'ja');

        if (in_array($locale, ['ja', 'en'])) {
            app()->setLocale($locale);
            // Cookie set කරනවා - session expire වුනත් remember කරන්න
            cookie()->queue(cookie()->forever('locale', $locale));
        }

        return $next($request);
    }
}
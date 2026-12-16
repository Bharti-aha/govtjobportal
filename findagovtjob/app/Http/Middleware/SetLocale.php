<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** @var list<string> */
    private array $supported = ['en', 'hi'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang', session('locale', config('app.locale', 'en')));

        if (! in_array($locale, $this->supported, true)) {
            $locale = 'en';
        }

        if ($request->has('lang')) {
            session(['locale' => $locale]);
        }

        App::setLocale($locale);
        Carbon::setLocale($locale === 'hi' ? 'hi' : 'en');

        return $next($request);
    }
}

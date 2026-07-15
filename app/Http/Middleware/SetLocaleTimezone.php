<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleTimezone
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            if ($user->timezone) {
                Config::set('app.timezone', $user->timezone);
                date_default_timezone_set($user->timezone);
            }
            if ($user->currency) {
                Config::set('app.currency', $user->currency);
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PemilikMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_pemilik) {
            abort(403);
        }

        return $next($request);
    }
}

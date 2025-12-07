<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsStudent
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'student') {
            abort(403, 'Samo studenti mogu vidjeti dostupne radove.');
        }

        return $next($request);
    }
}

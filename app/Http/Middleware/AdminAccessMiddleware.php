<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('connexion');
        }
        if (!auth()->user()->is_admin) {
            return redirect()->route('travail');
        }
        return $next($request);
    }
}

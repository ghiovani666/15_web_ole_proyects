<?php

namespace App\Http\Middleware;

use Closure;

class ForceUtf8Middleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        
        // Forzar encoding UTF-8 en la respuesta
        $response->header('Content-Type', 'text/html; charset=UTF-8');
        
        return $response;
    }
}
<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
         //'api/*', // Excluye todas las rutas API- Lo activamos ahora.. jorge
        //
        'pay/yape', // Ruta que quieres excluir de la verificación CSRF
    ];
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige que el usuario pueda entrar a una sección del panel, según su rol.
 * Uso en rutas: ->middleware('seccion:productos'). Ver User::PERMISOS.
 */
class SeccionAuth
{
    public function handle(Request $request, Closure $next, string $seccion): Response
    {
        Gate::authorize('acceder', $seccion);

        return $next($request);
    }
}

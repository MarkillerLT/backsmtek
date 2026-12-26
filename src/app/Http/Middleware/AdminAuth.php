<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cualquier trabajador (admin, ventas, RRHH) entra al panel; qué secciones
        // ve lo decide el gate 'acceder' en cada grupo de rutas.
        if (auth()->check() && auth()->user()->esTrabajador()) {
            return $next($request);
        }

        return redirect()->to('/');
    }
}

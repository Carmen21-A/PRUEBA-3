<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SessionCheck
{
    public function handle(Request $request, Closure $next)
    {
        // Verificar que haya sesión activa
        if (!$request->session()->has('persona_id')) {
            return redirect('/postularse/ingresar')->with('error', 'Debe iniciar sesión primero');
        }

        return $next($request);
    }
}

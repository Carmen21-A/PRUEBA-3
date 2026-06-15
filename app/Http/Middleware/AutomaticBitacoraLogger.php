<?php

namespace App\Http\Middleware;

use App\Services\BitacoraService;
use Closure;
use Illuminate\Http\Request;

class AutomaticBitacoraLogger
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->has('persona_id')) {
            $routeName = $request->route()?->getName();
            $method = $request->method();
            $path = $request->path();

            if ($routeName !== 'cu20.stream') {
                $accion = $routeName
                    ? "Acceso {$method} {$routeName}"
                    : "Acceso {$method} {$path}";

                BitacoraService::registrar(
                    $accion,
                    $request->ip(),
                    $request->session()->get('persona_id')
                );
            }
        }

        return $next($request);
    }
}

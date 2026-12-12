<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!in_array($user->rol, $roles, true)) {
            abort(403, 'Acceso denegado: su rol no tiene permisos para acceder a este recurso.');
        }

        return $next($request);
    }
}

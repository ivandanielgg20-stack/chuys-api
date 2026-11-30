<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Uso en rutas: ->middleware('rol:admin') o ->middleware('rol:admin,cocina')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'No autenticado. Envía un token válido.',
            ], 401);
        }

        $permitido = false;

        foreach ($roles as $rol) {
            if ($user->tieneRol($rol)) {
                $permitido = true;
                break;
            }
        }

        if (!$permitido) {
            return response()->json([
                'status' => 'error',
                'message' => 'No tienes permiso para realizar esta acción',
            ], 403);
        }

        return $next($request);
    }
}

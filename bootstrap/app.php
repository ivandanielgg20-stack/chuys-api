<?php

use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\EnsureRole;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Se ejecuta antes que cualquier otro middleware del grupo api
        $middleware->api(prepend: [
            ForceJsonResponse::class,
        ]);
        $middleware->alias([
            'rol' => EnsureRole::class,
        ]);


    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            // Solo las rutas de la API responden JSON; la web sigue igual
            if (!$request->is('api/*')) {
                return null;
            }

            // Respuestas que ya armamos nosotros (ej. el 400 de los Form Requests)
            if ($e instanceof HttpResponseException) {
                return $e->getResponse();
            }

            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No autenticado. Envía un token válido.',
                ], 401);
            }

            if ($e instanceof ValidationException) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Datos inválidos',
                    'errors' => $e->errors(),
                ], 400);
            }

            if ($e instanceof NotFoundHttpException) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Recurso no encontrado',
                ], 404);
            }

            if ($e instanceof MethodNotAllowedHttpException) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Método HTTP no permitido para esta ruta',
                ], 405);
            }

            if ($e instanceof HttpExceptionInterface) {
                $mensaje = $e->getMessage();

                if ($mensaje === '') {
                    $mensaje = 'Error en la petición';
                }

                return response()->json([
                    'status' => 'error',
                    'message' => $mensaje,
                ], $e->getStatusCode());
            }

            // Cualquier otro error inesperado: 500
            $respuesta = [
                'status' => 'error',
                'message' => 'Error interno del servidor',
            ];

            if (config('app.debug')) {
                // En desarrollo se muestra el detalle; en producción no
                $respuesta['detalle'] = $e->getMessage();
            }

            return response()->json($respuesta, 500);
        });
    })->create();

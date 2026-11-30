<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    // POST /api/v1/auth/register
    public function register(RegisterRequest $request): JsonResponse
    {
        $resultado = $this->authService->registrarCliente($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Cuenta creada correctamente',
            'token' => $resultado['token'],
            'user' => new UserResource($resultado['user']),
        ], 201);
    }

    // POST /api/v1/auth/login
    public function login(LoginRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $resultado = $this->authService->login($datos['email'], $datos['password']);

        if ($resultado === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Correo o contraseña incorrectos',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'token' => $resultado['token'],
            'user' => new UserResource($resultado['user']),
        ], 200);
    }

    // GET /api/v1/auth/me
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load('cliente');

        return response()->json([
            'status' => 'success',
            'user' => new UserResource($user),
        ], 200);
    }

    // POST /api/v1/auth/logout
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Sesion cerrada',
        ], 200);
    }
}

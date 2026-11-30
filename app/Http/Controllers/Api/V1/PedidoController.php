<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdateEstadoPedidoRequest;
use App\Http\Resources\PedidoResource;
use App\Models\Pedido;
use App\Services\PedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function __construct(private PedidoService $pedidoService)
    {
    }

    // GET /api/v1/pedidos  (opcional: ?estado=recibido)
    public function index(Request $request): JsonResponse
    {
        $estado = $request->query('estado');

        if ($estado !== null) {
            if (!in_array($estado, Pedido::ESTADOS, true)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Estado no válido. Usa: ' . implode(', ', Pedido::ESTADOS),
                ], 400);
            }
        }

        $pedidos = $this->pedidoService->listar($request->user(), $estado);

        return response()->json([
            'status' => 'success',
            'total' => $pedidos->count(),
            'data' => PedidoResource::collection($pedidos),
        ], 200);
    }

    // GET /api/v1/pedidos/{id}
    public function show(Request $request, string $id): JsonResponse
    {
        if (!ctype_digit($id)) {
            return $this->idInvalido();
        }

        $pedido = $this->pedidoService->buscarParaUsuario($request->user(), (int) $id);

        if ($pedido === null) {
            return $this->noEncontrado($id);
        }

        return response()->json([
            'status' => 'success',
            'data' => new PedidoResource($pedido),
        ], 200);
    }

    // POST /api/v1/pedidos
    public function store(StorePedidoRequest $request): JsonResponse
    {
        $pedido = $this->pedidoService->crear($request->user(), $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Pedido registrado correctamente',
            'data' => new PedidoResource($pedido),
        ], 201);
    }

    // PATCH /api/v1/pedidos/{id}/estado
    public function cambiarEstado(UpdateEstadoPedidoRequest $request, string $id): JsonResponse
    {
        if (!ctype_digit($id)) {
            return $this->idInvalido();
        }

        $pedido = $this->pedidoService->buscarParaUsuario($request->user(), (int) $id);

        if ($pedido === null) {
            return $this->noEncontrado($id);
        }

        $pedido = $this->pedidoService->cambiarEstado($pedido, $request->validated()['estado']);

        return response()->json([
            'status' => 'success',
            'message' => 'Pedido actualizado a "' . $pedido->estado . '"',
            'data' => new PedidoResource($pedido),
        ], 200);
    }

    private function idInvalido(): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'El id debe ser un número entero positivo',
        ], 400);
    }

    private function noEncontrado(string $id): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'No existe un pedido con id ' . $id,
        ], 404);
    }
}

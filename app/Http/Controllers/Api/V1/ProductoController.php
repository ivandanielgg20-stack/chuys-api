<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function __construct(private ProductoService $productoService)
    {
    }

    // GET /api/v1/productos
    public function index(): JsonResponse
    {
        $productos = $this->productoService->listar();

        return response()->json([
            'status' => 'success',
            'total' => $productos->count(),
            'data' => ProductoResource::collection($productos),
        ], 200);
    }

    // GET /api/v1/productos/{id}
    public function show(string $id): JsonResponse
    {
        if (!ctype_digit($id)) {
            return $this->idInvalido();
        }

        $producto = $this->productoService->buscar((int) $id);

        if ($producto === null) {
            return $this->noEncontrado($id);
        }

        return response()->json([
            'status' => 'success',
            'data' => new ProductoResource($producto),
        ], 200);
    }

    // POST /api/v1/productos
    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = $this->productoService->crear($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Producto creado correctamente',
            'data' => new ProductoResource($producto),
        ], 201);
    }

    // PUT /api/v1/productos/{id}
    public function update(UpdateProductoRequest $request, string $id): JsonResponse
    {
        if (!ctype_digit($id)) {
            return $this->idInvalido();
        }

        $datos = $request->validated();

        if (count($datos) === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Envía al menos un campo para actualizar',
            ], 400);
        }

        $producto = $this->productoService->buscar((int) $id);

        if ($producto === null) {
            return $this->noEncontrado($id);
        }

        $producto = $this->productoService->actualizar($producto, $datos);

        return response()->json([
            'status' => 'success',
            'message' => 'Producto actualizado correctamente',
            'data' => new ProductoResource($producto),
        ], 200);
    }

    // DELETE /api/v1/productos/{id}
    public function destroy(string $id): JsonResponse
    {
        if (!ctype_digit($id)) {
            return $this->idInvalido();
        }

        $producto = $this->productoService->buscar((int) $id);

        if ($producto === null) {
            return $this->noEncontrado($id);
        }

        $this->productoService->eliminar($producto);

        return response()->json([
            'status' => 'success',
            'message' => 'Producto eliminado correctamente',
            'id' => (int) $id,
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
            'message' => 'No existe un producto con id ' . $id,
        ], 404);
    }
}

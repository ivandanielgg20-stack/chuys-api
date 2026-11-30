<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;
use Illuminate\Http\JsonResponse;

class CategoriaController extends Controller
{
    // GET /api/v1/categorias
    public function index(): JsonResponse
    {
        $categorias = Categoria::withCount('productos')
            ->orderBy('orden')
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $categorias->count(),
            'data' => CategoriaResource::collection($categorias),
        ], 200);
    }
}

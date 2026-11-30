<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReglaNegocioException extends Exception
{
    public function __construct(string $mensaje, private int $codigoHttp = 400)
    {
        parent::__construct($mensaje);
    }

    // Laravel llama a este metodo automáticamente cuando la excepción no se atrapa
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $this->getMessage(),
        ], $this->codigoHttp);
    }
}

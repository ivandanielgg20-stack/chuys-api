<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoDetalleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'producto_id' => $this->producto_id,
            'nombre_producto' => $this->nombre_producto,
            'cantidad' => $this->cantidad,
            'presentacion' => $this->presentacion,
            'extras' => $this->extras,
            'precio_unitario' => $this->precio_unitario,
            'importe' => $this->importe,
            'notas' => $this->notas,
        ];
    }
}

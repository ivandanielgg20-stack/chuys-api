<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;

use Illuminate\Http\Resources\Json\JsonResource;
class ProductoResource extends JsonResource{
    public function toArray(Request $request): array{
        $nombreCategoria= null;
        if ($this->categoria !== null){
            $nombreCategoria= $this->categoria->nombre;

        }
        return[
            'id' => $this->id,
            'categoria_id' => $this->categoria_id,
            'categoria' => $nombreCategoria,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio,
            'tiempo_preparacion_min' => $this->tiempo_preparacion_min,
            'disponible' => $this->disponible,
            'es_mas_pedido' => $this->es_mas_pedido,
            'imagen_url' => $this->imagen_url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

    }
}

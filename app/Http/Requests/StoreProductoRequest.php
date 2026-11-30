<?php

namespace App\Http\Requests;

class StoreProductoRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'tiempo_preparacion_min' => ['sometimes', 'integer', 'min:1', 'max:180'],
            'disponible' => ['sometimes', 'boolean'],
            'es_mas_pedido' => ['sometimes', 'boolean'],
            'imagen_url' => ['nullable', 'url', 'max:255'],
        ];
    }
}

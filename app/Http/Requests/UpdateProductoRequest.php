<?php

namespace App\Http\Requests;

class UpdateProductoRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'categoria_id' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'tiempo_preparacion_min' => ['sometimes', 'required', 'integer', 'min:1', 'max:180'],
            'disponible' => ['sometimes', 'required', 'boolean'],
            'es_mas_pedido' => ['sometimes', 'required', 'boolean'],
            'imagen_url' => ['sometimes', 'nullable', 'url', 'max:255'],
        ];
    }
}

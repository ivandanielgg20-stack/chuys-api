<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cliente = null;

        if ($this->cliente !== null) {
            $cliente = [
                'id' => $this->cliente->id,
                'telefono' => $this->cliente->telefono,
                'direccion' => $this->cliente->direccion,
                'puntos' => $this->cliente->puntos,
            ];
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'rol' => $this->rol,
            'cliente' => $cliente,
        ];
    }
}

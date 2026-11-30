<?php

namespace App\Http\Requests;

class UpdateEstadoPedidoRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'estado' => ['required', 'in:en_preparacion,listo,entregado,cancelado'],
        ];
    }
}

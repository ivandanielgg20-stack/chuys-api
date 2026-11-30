<?php

namespace App\Http\Requests;

class StorePedidoRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'tipo' => ['required', 'in:para_llevar,domicilio,comedor'],
            'metodo_pago' => ['required', 'in:tarjeta,efectivo,transferencia'],
            'direccion_entrega' => ['nullable', 'required_if:tipo,domicilio', 'string', 'max:255'],
            'mesa' => ['nullable', 'required_if:tipo,comedor', 'string', 'max:10'],
            'notas' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:20'],
            'items.*.presentacion' => ['sometimes', 'in:sola,con_papas,combo'],
            'items.*.extras' => ['sometimes', 'array'],
            'items.*.extras.*' => ['string', 'distinct', 'in:tocino,queso,jalapenos'],
            'items.*.notas' => ['nullable', 'string', 'max:100'],
        ];
    }
}

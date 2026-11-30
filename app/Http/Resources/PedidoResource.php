<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Cliente (puede ser null en pedidos de mostrador)
        $cliente = null;
        if ($this->cliente !== null) {
            $nombre = null;
            if ($this->cliente->user !== null) {
                $nombre = $this->cliente->user->name;
            }
            $cliente = [
                'id' => $this->cliente->id,
                'nombre' => $nombre,
                'telefono' => $this->cliente->telefono,
            ];
        }

        // Total de artículos y tiempo estimado (el producto que más tarda)
        $totalArticulos = 0;
        $tiempoEstimado = 0;
        foreach ($this->detalles as $detalle) {
            $totalArticulos = $totalArticulos + $detalle->cantidad;

            if ($detalle->producto !== null) {
                if ($detalle->producto->tiempo_preparacion_min > $tiempoEstimado) {
                    $tiempoEstimado = $detalle->producto->tiempo_preparacion_min;
                }
            }
        }

        return [
            'id' => $this->id,
            'folio' => 1000 + $this->id,
            'estado' => $this->estado,
            'tipo' => $this->tipo,
            'canal' => $this->canal,
            'metodo_pago' => $this->metodo_pago,
            'codigo_recoger' => $this->codigo_recoger,
            'direccion_entrega' => $this->direccion_entrega,
            'mesa' => $this->mesa,
            'notas' => $this->notas,
            'subtotal' => $this->subtotal,
            'iva' => $this->iva,
            'total' => $this->total,
            'total_articulos' => $totalArticulos,
            'tiempo_estimado_min' => $tiempoEstimado,
            'cliente' => $cliente,
            'detalles' => PedidoDetalleResource::collection($this->detalles),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}




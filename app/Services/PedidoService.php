<?php

namespace App\Services;

use App\Exceptions\ReglaNegocioException;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PedidoService
{
    // Precios con IVA incluido que se suman al precio base del producto
    private const PRESENTACIONES = [
        'sola' => 0,
        'con_papas' => 45,
        'combo' => 75,
    ];

    private const EXTRAS = [
        'tocino' => 25,
        'queso' => 20,
        'jalapenos' => 15,
    ];

    private const TASA_IVA = 0.16;

    // Relaciones que siempre se cargan al regresar un pedido
    private const RELACIONES = ['detalles.producto', 'cliente.user'];

    public function crear(User $user, array $datos): Pedido
    {
        $pedido = DB::transaction(function () use ($user, $datos) {
            // 1. ¿Quién hace el pedido?
            $clienteId = null;
            $canal = 'mostrador';

            if ($user->tieneRol(User::ROL_CLIENTE)) {
                if ($user->cliente === null) {
                    throw new ReglaNegocioException('El usuario no tiene perfil de cliente', 400);
                }
                $clienteId = $user->cliente->id;
                $canal = 'app';
            }

            // 2. Calcular cada línea con los precios de la base de datos
            $lineas = [];
            $total = 0;

            foreach ($datos['items'] as $item) {
                $producto = Producto::find($item['producto_id']);

                if ($producto === null) {
                    throw new ReglaNegocioException('El producto ' . $item['producto_id'] . ' no existe', 400);
                }

                if (!$producto->disponible) {
                    throw new ReglaNegocioException('El producto ' . $producto->nombre . ' no está disponible', 409);
                }

                $presentacion = 'sola';
                if (isset($item['presentacion'])) {
                    $presentacion = $item['presentacion'];
                }

                $extras = [];
                if (isset($item['extras'])) {
                    $extras = $item['extras'];
                }

                $precioUnitario = $producto->precio + self::PRESENTACIONES[$presentacion];

                foreach ($extras as $extra) {
                    $precioUnitario = $precioUnitario + self::EXTRAS[$extra];
                }

                $importe = round($precioUnitario * $item['cantidad'], 2);
                $total = $total + $importe;

                $notas = null;
                if (isset($item['notas'])) {
                    $notas = $item['notas'];
                }

                $lineas[] = [
                    'producto_id' => $producto->id,
                    'nombre_producto' => $producto->nombre,
                    'cantidad' => $item['cantidad'],
                    'presentacion' => $presentacion,
                    'extras' => $extras,
                    'precio_unitario' => $precioUnitario,
                    'importe' => $importe,
                    'notas' => $notas,
                ];
            }

            // 3. Desglose de IVA (los precios ya lo incluyen)
            $subtotal = round($total / (1 + self::TASA_IVA), 2);
            $iva = round($total - $subtotal, 2);

            // 4. Guardar encabezado y detalles
            $pedido = Pedido::create([
                'cliente_id' => $clienteId,
                'user_id' => $user->id,
                'tipo' => $datos['tipo'],
                'canal' => $canal,
                'estado' => Pedido::ESTADO_RECIBIDO,
                'metodo_pago' => $datos['metodo_pago'],
                'direccion_entrega' => $datos['direccion_entrega'] ?? null,
                'mesa' => $datos['mesa'] ?? null,
                'codigo_recoger' => $this->generarCodigoRecoger(),
                'subtotal' => $subtotal,
                'iva' => $iva,
                'total' => round($total, 2),
                'notas' => $datos['notas'] ?? null,
            ]);

            foreach ($lineas as $linea) {
                $pedido->detalles()->create($linea);
            }

            return $pedido;
        });

        $pedido->load(self::RELACIONES);

        return $pedido;
    }

    /**
     * El cliente solo ve sus pedidos; admin y cocina ven todos.
     */
    public function listar(User $user, ?string $estado): Collection
    {
        $consulta = Pedido::with(self::RELACIONES)->orderByDesc('created_at');

        if ($user->tieneRol(User::ROL_CLIENTE)) {
            if ($user->cliente === null) {
                return new Collection();
            }
            $consulta->where('cliente_id', $user->cliente->id);
        }

        if ($estado !== null) {
            $consulta->where('estado', $estado);
        }

        return $consulta->get();
    }

    /**
     * Regresa el pedido solo si el usuario tiene derecho a verlo; si no, null.
     */
    public function buscarParaUsuario(User $user, int $id): ?Pedido
    {
        $pedido = Pedido::with(self::RELACIONES)->find($id);

        if ($pedido === null) {
            return null;
        }

        if ($user->tieneRol(User::ROL_CLIENTE)) {
            if ($user->cliente === null) {
                return null;
            }
            if ($pedido->cliente_id !== $user->cliente->id) {
                return null;
            }
        }

        return $pedido;
    }

    public function cambiarEstado(Pedido $pedido, string $nuevoEstado): Pedido
    {
        $permitidos = $this->estadosSiguientes($pedido->estado);

        if (!in_array($nuevoEstado, $permitidos, true)) {
            throw new ReglaNegocioException(
                'No se puede cambiar el pedido de "' . $pedido->estado . '" a "' . $nuevoEstado . '"',
                409
            );
        }

        DB::transaction(function () use ($pedido, $nuevoEstado) {
            $pedido->update(['estado' => $nuevoEstado]);

            // Al entregar se suman los puntos Chuys: 1 punto por cada $10
            if ($nuevoEstado === Pedido::ESTADO_ENTREGADO) {
                if ($pedido->cliente !== null) {
                    $puntos = (int) round($pedido->total / 10);
                    $pedido->cliente->increment('puntos', $puntos);
                }
            }
        });

        $pedido->load(self::RELACIONES);

        return $pedido;
    }

    /**
     * Flujo de cocina: recibido -> en_preparacion -> listo -> entregado.
     * Solo se puede cancelar antes de que esté listo.
     */
    private function estadosSiguientes(string $estadoActual): array
    {
        switch ($estadoActual) {
            case Pedido::ESTADO_RECIBIDO:
                return [Pedido::ESTADO_EN_PREPARACION, Pedido::ESTADO_CANCELADO];
            case Pedido::ESTADO_EN_PREPARACION:
                return [Pedido::ESTADO_LISTO, Pedido::ESTADO_CANCELADO];
            case Pedido::ESTADO_LISTO:
                return [Pedido::ESTADO_ENTREGADO];
            default:
                // entregado y cancelado son estados finales
                return [];
        }
    }

    /**
     * Código corto para recoger en caja, ej. "K7-42".
     */
    private function generarCodigoRecoger(): string
    {
        $letra = chr(random_int(65, 90));
        $digito = random_int(1, 9);
        $numero = str_pad((string) random_int(0, 99), 2, '0', STR_PAD_LEFT);

        return $letra . $digito . '-' . $numero;
    }
}

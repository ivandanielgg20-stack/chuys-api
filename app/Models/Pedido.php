<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    public const ESTADO_RECIBIDO = 'recibido';
    public const ESTADO_EN_PREPARACION = 'en_preparacion';
    public const ESTADO_LISTO = 'listo';
    public const ESTADO_ENTREGADO = 'entregado';
    public const ESTADO_CANCELADO = 'cancelado';

    public const ESTADOS = [
        self::ESTADO_RECIBIDO,
        self::ESTADO_EN_PREPARACION,
        self::ESTADO_LISTO,
        self::ESTADO_ENTREGADO,
        self::ESTADO_CANCELADO,
    ];

    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'user_id',
        'tipo',
        'canal',
        'estado',
        'metodo_pago',
        'direccion_entrega',
        'mesa',
        'codigo_recoger',
        'subtotal',
        'iva',
        'total',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'cliente_id' => 'integer',
            'user_id' => 'integer',
            'subtotal' => 'float',
            'iva' => 'float',
            'total' => 'float',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Usuario que registró el pedido (el cliente en la app o el staff en mostrador)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }
}

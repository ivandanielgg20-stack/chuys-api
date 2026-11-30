<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $table = 'productos';
    // Valores por defecto al crear un producto (los mismos que la migración)
    protected $attributes = [
        'tiempo_preparacion_min' => 10,
        'disponible' => true,
        'es_mas_pedido' => false,
    ];
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'tiempo_preparacion_min',
        'disponible',
        'es_mas_pedido',
        'imagen_url',

    ];
    protected function casts(): array
    {
        return [
            'precio'=> 'float',
            'tiempo_preparacion_min'=> 'integer',
            'disponible'=> 'boolean',
            'es_mas_pedido'=> 'boolean',

        ];

    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);

    }
}

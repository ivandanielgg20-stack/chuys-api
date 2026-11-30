<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // Hamburguesas
            ['categoria' => 'Hamburguesas', 'nombre' => 'Chuys Clásica', 'descripcion' => 'Carne a la plancha, queso americano, lechuga, jitomate y cebolla.', 'precio' => 139, 'tiempo' => 12, 'mas_pedido' => false],
            ['categoria' => 'Hamburguesas', 'nombre' => 'Doble Chuys', 'descripcion' => 'Doble carne a la plancha, doble queso americano, tocino crujiente y pan con ajonjolí.', 'precio' => 189, 'tiempo' => 15, 'mas_pedido' => true],
            ['categoria' => 'Hamburguesas', 'nombre' => 'Chuys BBQ', 'descripcion' => 'Carne, queso, aros de cebolla y salsa BBQ de la casa.', 'precio' => 169, 'tiempo' => 14, 'mas_pedido' => false],
            ['categoria' => 'Hamburguesas', 'nombre' => 'Jalapeña', 'descripcion' => 'Carne, queso y jalapeños asados.', 'precio' => 159, 'tiempo' => 13, 'mas_pedido' => false],
            ['categoria' => 'Hamburguesas', 'nombre' => 'Hawaiana', 'descripcion' => 'Carne, queso, piña asada y jamón.', 'precio' => 159, 'tiempo' => 13, 'mas_pedido' => false],
            ['categoria' => 'Hamburguesas', 'nombre' => 'Chuys Kids', 'descripcion' => 'Hamburguesa sencilla tamaño infantil.', 'precio' => 99, 'tiempo' => 10, 'mas_pedido' => false],

            // Costillitas
            ['categoria' => 'Costillitas', 'nombre' => 'Costillitas BBQ ½', 'descripcion' => 'Medio costillar de cerdo bañado en salsa de la casa.', 'precio' => 229, 'tiempo' => 18, 'mas_pedido' => true],

            // Cortes
            ['categoria' => 'Cortes', 'nombre' => 'Aguja Norteña', 'descripcion' => 'Con chorizo y chile toreado.', 'precio' => 259, 'tiempo' => 20, 'mas_pedido' => true],
            ['categoria' => 'Cortes', 'nombre' => 'Chorizo asado', 'descripcion' => 'Chorizo al carbón con tortillas.', 'precio' => 119, 'tiempo' => 12, 'mas_pedido' => false],

            // Complementos
            ['categoria' => 'Complementos', 'nombre' => 'Papas a la francesa', 'descripcion' => 'Porción de papas a la francesa.', 'precio' => 59, 'tiempo' => 8, 'mas_pedido' => false],
            ['categoria' => 'Complementos', 'nombre' => 'Papas gajo', 'descripcion' => 'Papas gajo sazonadas.', 'precio' => 65, 'tiempo' => 8, 'mas_pedido' => false],
            ['categoria' => 'Complementos', 'nombre' => 'Aros de cebolla', 'descripcion' => 'Aros de cebolla empanizados.', 'precio' => 69, 'tiempo' => 8, 'mas_pedido' => false],

            // Bebidas
            ['categoria' => 'Bebidas', 'nombre' => 'Refresco 600 ml', 'descripcion' => 'Refresco embotellado de 600 ml.', 'precio' => 35, 'tiempo' => 1, 'mas_pedido' => false],
        ];

        foreach ($productos as $datos) {
            $categoria = Categoria::where('nombre', $datos['categoria'])->first();

            if ($categoria === null) {
                // Si la categoría no existe, se salta este producto
                continue;
            }

            Producto::create([
                'categoria_id' => $categoria->id,
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'],
                'precio' => $datos['precio'],
                'tiempo_preparacion_min' => $datos['tiempo'],
                'disponible' => true,
                'es_mas_pedido' => $datos['mas_pedido'],
                'imagen_url' => null,
            ]);
        }
    }
}

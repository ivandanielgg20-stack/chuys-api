<?php

namespace App\Services;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class ProductoService{
      public function listar(): Collection{
          return Producto::with('categoria')
              ->orderBy('categoria_id')
              ->orderBy('nombre')
              ->get();

      }

      public function buscar(int $id): ?Producto{

          return Producto::with('categoria')->find($id);

      }
      public function crear(array $datos): Producto{
          $producto = Producto::create($datos);
          $producto->load('categoria');
          return $producto;

      }

      public function actualizar(Producto $producto, array $datos): Producto{
          $producto->update($datos);
          $producto->load('categoria');
          return $producto;

      }

      public function eliminar (Producto $producto): void{
          $producto->delete();
      }
  }

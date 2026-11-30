<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('nombre',100);
            $table->string('descripcion',255)->nullable();
            $table-> decimal('precio',8,2);
            $table-> unsignedInteger('tiempo_preparacion_min')->default(10);
            $table-> boolean('disponible')->default(true);
            $table->boolean('es_mas_pedido')->default(false);
            $table->string('imagen_url',255)->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};

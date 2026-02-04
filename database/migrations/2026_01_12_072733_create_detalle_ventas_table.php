<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();

            // Relación con ventas
            $table->foreignId('venta_id')
                  ->constrained('ventas')   // tabla ventas.id
                  ->onDelete('cascade');

            // Relación con productos
            $table->foreignId('producto_id')
                  ->constrained('posts') // tabla productos.id
                  ->onDelete('restrict');

            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};

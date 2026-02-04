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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();

            // Relación con productos (tabla posts)
            $table->foreignId('product_id')
                  ->constrained('posts')   // nombre de tu tabla de productos
                  ->onDelete('cascade');

            $table->unsignedInteger('cantidad');

            // Guardar precio y costo al momento de la venta
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('costo_unitario', 12, 2);

            // Opcional: total de la venta (cantidad * precio_unitario)
            $table->decimal('total', 14, 2)->nullable();

            $table->timestamps(); // created_at = momento exacto de la venta
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};

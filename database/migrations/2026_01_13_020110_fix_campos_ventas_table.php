<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table): void {
            // Quitar product_id si existe
            if (Schema::hasColumn('ventas', 'product_id')) {
                $table->dropColumn('product_id');
            }

            // Agregar precio_unitario si no existe
            if (! Schema::hasColumn('ventas', 'precio_unitario')) {
                $table->decimal('precio_unitario', 10, 2)->nullable();
            }

            // Agregar costo_unitario si no existe
            if (! Schema::hasColumn('ventas', 'costo_unitario')) {
                $table->decimal('costo_unitario', 10, 2)->nullable();
            }

            // Agregar total si no existe
            if (! Schema::hasColumn('ventas', 'total')) {
                $table->decimal('total', 10, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table): void {
            // Borrar los campos agregados
            if (Schema::hasColumn('ventas', 'precio_unitario')) {
                $table->dropColumn('precio_unitario');
            }
            if (Schema::hasColumn('ventas', 'costo_unitario')) {
                $table->dropColumn('costo_unitario');
            }
            if (Schema::hasColumn('ventas', 'total')) {
                $table->dropColumn('total');
            }

            // Volver a crear product_id si no existe
            if (! Schema::hasColumn('ventas', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable();
            }
        });
    }
};

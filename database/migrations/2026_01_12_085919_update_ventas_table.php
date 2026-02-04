<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('ventas', function (Blueprint $table) {
            // $table->unsignedBigInteger('cliente_id')->nullable();
           $table->dropColumn('precio_unitario');
            $table->dropColumn('costo_unitario');
            $table->dropColumn('total');
        });
    }

    public function down()
    {
        Schema::table('ventas', function (Blueprint $table) {
            // $table->unsignedBigInteger('cliente_id')->nullable();
            $table->decimal('precio_unitario', 10, 2)->nullable();
            $table->decimal('costo_unitario', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
        });
    }

};

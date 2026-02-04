<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class VentasController extends Controller
{
    public function store(Request $request)
    {
        // $request->items viene del formulario/carrito:
        // [
        //   ['producto_id' => 1, 'cantidad' => 2],
        //   ['producto_id' => 5, 'cantidad' => 1],
        // ]

        $items = $request->input('items', []);

        DB::transaction(function () use ($items) {

            $total = 0;

            // 1) Crear la venta
            $venta = Venta::create([
                'fecha' => now(),
                'total' => 0,  // se actualiza más abajo
            ]);

            foreach ($items as $item) {
                $product = Post::lockForUpdate()->findOrFail($item['producto_id']);
                $cantidad = (int) $item['cantidad'];

                // 2) Verificar stock suficiente
                if ($product->stock < $cantidad) {
                    throw new \Exception("No hay stock suficiente para {$product->nombre}");
                }

                // 3) Calcular precios
                $precioUnit = $product->precio;
                $subtotal   = $precioUnit * $cantidad;
                $total     += $subtotal;

                // 4) Crear detalle de venta
              DetalleVenta::create([
                'venta_id'        => $venta->id,
                'producto_id'      => $product->id,     // OJO: product_id, no producto_id
                'cantidad'        => $cantidad,
                'precio_unitario' => $precioUnit,
                'costo_unitario'  => $product->costo_compra ?? 0, // si tienes ese campo
                'total'           => $subtotal,        // subtotal de la línea
            ]);

                // 5) Actualizar stock
                $product->decrement('stock', $cantidad); // stock = stock - cantidad [web:374][web:381]
            }

            // 6) Actualizar total de la venta
            $venta->update(['total' => $total]);
        });

        return redirect()->route('ventas.index')
            ->with('success', 'Venta registrada y stock actualizado.');
    }
}

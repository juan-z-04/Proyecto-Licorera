<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Post::all();
        return view('admin.auth.productsAll', compact('products'));
    }


    public function searchNavbar(Request $request)
    {
        $q = $request->input('q');

        // normalizar el texto buscado a minúsculas
        $qLower = mb_strtolower($q, 'UTF-8');

        $products = Post::query()
        ->when($q, function ($query, $q) {
             $query->where('Descripcion', 'ILIKE', '%'.$q.'%')
                   ->orWhere('Categoria', 'ILIKE', '%'.$q.'%');
        })
     ->get();


      return view('admin.auth.productsAll', compact('products', 'q'));
    }

    public function productsSearch()
    {
         return view('admin.auth.productsSearch');
    }


      public function search(Request $request): \Illuminate\View\View
    {
        $query = Post::query();

        $id = $request->input('id');
        $descripcion = $request->input('descripcion');
        $categoria = $request->input('categoria');

        if ($id) {
            $query->where('id', $id);
        }

        if ($descripcion) {
        $query->whereRaw('LOWER("Descripcion") LIKE ?', ['%'.mb_strtolower($descripcion, 'UTF-8').'%']);
        }

        if ($categoria) {
        $query->whereRaw('LOWER("Categoria") LIKE ?', ['%'.mb_strtolower($categoria, 'UTF-8').'%']);
        }

        $products = $query->get();

        return view('admin.auth.productsAll', compact('products', 'id', 'descripcion', 'categoria'));
    }

    public function profits()
{
    // Agrupar por producto usando detalle_ventas
    $ventas = DetalleVenta::select(
            'detalle_ventas.producto_id',
            DB::raw('SUM(detalle_ventas.cantidad) as total_cantidad'),
            DB::raw('SUM(detalle_ventas.cantidad * detalle_ventas.precio_unitario) as total_ventas'),
            DB::raw('SUM(detalle_ventas.cantidad * detalle_ventas.costo_unitario) as total_costos')
        )
        ->with('product:id,Nombre')   // rel. en modelo DetalleVenta
        ->groupBy('detalle_ventas.producto_id')
        ->get();

    $totalSales  = 0;
    $totalCost   = 0;
    $totalProfit = 0;
    $products    = [];

    foreach ($ventas as $venta) {
        $ventasProducto = (int) $venta->total_ventas;
        $costosProducto = (int) $venta->total_costos;
        $utilidad       = $ventasProducto - $costosProducto;

        $totalSales  += $ventasProducto;
        $totalCost   += $costosProducto;
        $totalProfit += $utilidad;

        $products[] = (object) [
            'Nombre'         => $venta->product->Nombre ?? 'Producto #'.$venta->producto_id,
            'vendidos'       => $venta->total_cantidad,
            'ventas_total'   => $ventasProducto,
            'costo_total'    => $costosProducto,
            'utilidad_total' => $utilidad,
        ];
    }

    return view('admin.auth.utilidades', compact('products', 'totalSales', 'totalCost', 'totalProfit'));
}


    public function create()
    {
        return view('admin.auth.productCreate');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'Nombre'      => 'required|string|max:255',
            'Descripcion' => 'nullable|string',
            'Categoria'   => 'required|string|max:255',
            'Marca'       => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'Estado'      => 'required|in:Disponible,Agotado',
            'Product_img' => 'nullable|image|max:2048', 
            'costo_compra' => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'vendidos'     => 'nullable|integer|min:0',

        ]);

        if ($request->hasFile('Product_img')) {
        $file     = $request->file('Product_img');
        $filename = time().'_'.$file->getClientOriginalName(); // nombre único

        // mover a public/img/products
        $file->move(public_path('img/products'), $filename);

        // guardar en BD la ruta relativa desde public
        $validated['Product_img'] = 'img/products/'.$filename;
    }

         // Crear producto
        // $validated = $request->all();
        Post::create($validated);
        return redirect(route('admin.products'))->with('success', 'Producto creado exitosamente');
    }

    public function edit($id)
    {
        $product = Post::findOrFail($id);
        return view('admin.auth.productEdit', compact('product'));
    }

   public function update(Request $request, $id)
    {
        $product = Post::findOrFail($id);

        $validated = $request->validate([
            'Nombre'      => 'required|string|max:255',
            'Descripcion' => 'nullable|string',
            'Categoria'   => 'required|string|max:255',
            'Marca'       => 'required|string|max:255',
            'precio'      => 'required|numeric|min:0',
            'Estado'      => 'required|in:Disponible,Agotado',
            'Product_img' => 'nullable|image|max:2048', 
            'costo_compra' => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'vendidos'     => 'nullable|integer|min:0',

        ]);

        if ($request->hasFile('Product_img')) {
        $file     = $request->file('Product_img');
        $filename = time().'_'.$file->getClientOriginalName(); // nombre único

        // mover a public/img/products
        $file->move(public_path('img/products'), $filename);

        // guardar en BD la ruta relativa desde public
        $validated['Product_img'] = 'img/products/'.$filename;
    }

        // Actualizar el producto
        //  $validated = $request->all();
        $product->update($validated);
        return redirect(route('admin.products'))
            ->with('success', 'Producto actualizado exitosamente');
       
    }


    public function destroy($id)
    {
        $product = Post::findOrFail($id);

        // Eliminar imagen si existe
        if ($product->Product_img && $product->Product_img !== 'products/default.jpg') {
            Storage::disk('public')->delete($product->Product_img);
        }

        $product->delete();
        return redirect(route('admin.products'))->with('success', 'Producto eliminado exitosamente');
    }
}

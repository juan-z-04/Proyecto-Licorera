<?php

namespace App\Http\Controllers\Clients;

use App\Models\Post; 
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        // solo productos activos, ordénalos como prefieras
        $products = Post::where('Estado', 'Disponible')
                        ->orderBy('Categoria')
                        ->orderBy('Nombre')
                        ->get();

        return view('clients.catalogo', compact('products'));
    }


    public function productDestacados()
    {
        // Puedes elegir la lógica que quieras: últimos, más vendidos, aleatorios, etc.
        $productosDestacados = Post::where('Estado', 'Disponible')   // tu modelo real
            ->orderBy('created_at', 'desc')
            ->take(8) // 8 tarjetas como en tu ejemplo
            ->get();

        return view('home', compact('productosDestacados'));

    }

     public function consultproduct(Request $request)
    {
        $search = $request->q;

        $productos = Post::when($search, function ($q) use ($search) {
                $q->where('Categoria', 'ILIKE', "%{$search}%")
                  ->orWhere('Descripcion', 'ILIKE', "%{$search}%")
                  ->orWhere('Marca', 'ILIKE', "%{$search}%");
                  
            })
            ->get();

        return view('clients.catalogoHome', compact('productos'));
    }
}

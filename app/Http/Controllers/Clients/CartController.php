<?php

// app/Http/Controllers/CartController.php
namespace App\Http\Controllers\Clients;

use Illuminate\Http\Request;
use App\Models\Post; // tu modelo de productos
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Post $product)
    {
        $cart = session('cart', []);

        $qty = (int) $request->input('qty', 1);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'name'  => $product->Nombre,
                'price' => $product->precio,      // campo de precio en tu tabla
                'image' => $product->imagen ?? null,
                'qty'   => $qty,
            ];
        }

        session(['cart' => $cart]);

        return back();
    }

    public function update(Request $request, Post $product)
    {
        $cart = session('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] = (int) $request->input('qty', 1);
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Post $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back();
    }
}

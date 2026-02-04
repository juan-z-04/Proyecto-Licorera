<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
// use App\Http\Controllers\CreatepostController

class CreatePostController extends Controller

{
    public function createpost(Request $request){

        $post = new Post;
        $post->Nombre = $request->Nombre;
        $post->Content_img = $request->Content_img;
        $post->Categoria = $request->Categoria;
        $post->Talla = $request->Talla;
        $post->precio =$request->precio;
        $post->save();

        return $post;
    }
    
}

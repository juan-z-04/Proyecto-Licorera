<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class UpdatepostController extends Controller
{
    
    public function updatepost(Request $request){

        //Consultar por id

        // $post = Post::find(3);
        // return($post);

        $post = Post::where("Nombre", $request->Nombre)->first();
        $post->Content_img= $request->Content_img;
        $post->save();
        return($post);  

    }
}

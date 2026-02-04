<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class ConsultarpostController extends Controller
{
    public function consultarpost (Request $request) {

        $post = Post::find($request->Id);
        return($post);
}
}
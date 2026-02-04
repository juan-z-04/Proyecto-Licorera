<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // <--- Asegura importar tu modelo

class DeletepostController extends Controller
{
    public function deletepost($Id)
    {
        // Buscar el registro en la BD
        $post = Post::find($Id);

        // Validar si no existe
        if (!$post) {
            return response()->json([
                'error' => "El registro con ID $Id no existe"
            ], 404);
        }

        // Eliminar
        $post->delete();

        return response()->json([   
            'message' => "Eliminado exitosamente"
        ], 200);
    }
}

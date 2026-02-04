<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'cliente_id',
        'precio_unitario',
        'costo_unitario',
        'total',
    ];
    
     public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }


    // public function product()
    // {
    //     return $this->belongsTo(Post::class, 'product_id');
    // }

   

}
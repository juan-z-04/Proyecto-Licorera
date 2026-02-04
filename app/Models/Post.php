<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Post extends Model
{
    use Notifiable;

    protected $table = 'posts';

    protected $fillable = [
        'Nombre',
        'Descripcion',
        'Categoria',
        'Product_img',
        'Marca',
        'precio',
        'Estado',
        'costo_compra',
        'stock',
        'vendidos',
    ];
    

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }
    // Un producto aparece en muchos detalles de venta
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }
}

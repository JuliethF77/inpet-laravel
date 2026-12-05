<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';

    protected $primaryKey = 'id_producto';

    public $timestamps = false;

    protected $fillable = [
    'nombre',
    'codigo_barras',
    'descripcion',
    'imagen_url',
    'precio_compra',
    'precio_venta',
    'cantidad',
    'fecha_entrega',
    'fecha_vencimiento',
    'estado',
    'id_proveedor',
    'id_categoria',
    'id_especie',
];

// Relación con la categoría del producto
public function categoria()
{
    return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
}

}
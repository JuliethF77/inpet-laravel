<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'venta';

    protected $primaryKey = 'id_venta';

    public $timestamps = false;

    protected $fillable = [
        'fecha_venta',
        'monto_final',
        'metodo_pago',
        'estado',
        'id_empleado',
        'id_cliente',
    ];
}

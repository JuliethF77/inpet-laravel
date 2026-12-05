<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
    'documento',
    'nombre',
    'apellido',
    'fecha_nacimiento',
    'telefono',
    'direccion',
    'cargo',
    'rol',
    'contrasena',
    'estado',
    'correo',
];

}


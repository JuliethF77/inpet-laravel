<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    // Mostrar todos los servicios
    public function index()
    {
        $servicios = Servicio::all();

        return view('servicios.index', compact('servicios'));
    }
}

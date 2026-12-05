<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class CatalogoController extends Controller
{
    // Mostrar los productos organizados por especie
    public function index()
    {
        $perros = Producto::with('categoria')
            ->where('id_especie', 1)
            ->where('estado', 'A')
            ->get();

        $gatos = Producto::with('categoria')
            ->where('id_especie', 2)
            ->where('estado', 'A')
            ->get();

        $peces = Producto::with('categoria')
            ->where('id_especie', 3)
            ->where('estado', 'A')
            ->get();

        $aves = Producto::with('categoria')
            ->where('id_especie', 4)
            ->where('estado', 'A')
            ->get();

        $pequenos = Producto::with('categoria')
            ->where('id_especie', 5)
            ->where('estado', 'A')
            ->get();

        return view('catalogo.index', compact(
            'perros',
            'gatos',
            'peces',
            'aves',
            'pequenos'
        ));
    }
}
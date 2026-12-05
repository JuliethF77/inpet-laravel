<?php

namespace App\Http\Controllers;

use App\Models\Especie;
use Illuminate\Http\Request;

class EspecieController extends Controller
{
    // Mostrar todas las especies
    public function index()
    {
        $especies = Especie::all();

        return view('especies.index', compact('especies'));
    }
}

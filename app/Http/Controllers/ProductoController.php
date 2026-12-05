<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $productos = Producto::all();

        return view('productos.index', compact('productos'));
    }

    // Mostrar formulario para registrar un producto
public function create()
{
    return view('productos.create');
}

// Guardar un nuevo producto
public function store(Request $request)
{
    $datos = $request->validate([
        'nombre' => 'required|string|max:100',
        'codigo_barras' => 'required|string',
        'descripcion' => 'nullable|string',
        'imagen_url' => 'nullable|string',
        'precio_compra' => 'required|numeric',
        'precio_venta' => 'required|numeric',
        'cantidad' => 'required|integer',
        'fecha_entrega' => 'nullable|date',
        'fecha_vencimiento' => 'nullable|date',
        'id_proveedor' => 'nullable|integer',
        'id_categoria' => 'nullable|integer',
        'id_especie' => 'nullable|integer',
    ]);

    Producto::create($datos);

    return redirect('/productos')->with('mensaje', 'Producto registrado correctamente');
}

// Mostrar formulario para editar un producto
public function edit($id)
{
    $producto = Producto::findOrFail($id);

    return view('productos.edit', compact('producto'));
}

// Actualizar un producto
public function update(Request $request, $id)
{
    $producto = Producto::findOrFail($id);

    $datos = $request->validate([
        'nombre' => 'required|string|max:100',
        'codigo_barras' => 'required|string',
        'descripcion' => 'nullable|string',
        'imagen_url' => 'nullable|string',
        'precio_compra' => 'required|numeric',
        'precio_venta' => 'required|numeric',
        'cantidad' => 'required|integer',
        'fecha_entrega' => 'required|date',
        'fecha_vencimiento' => 'nullable|date',
        'id_proveedor' => 'nullable|integer',
        'id_categoria' => 'nullable|integer',
        'id_especie' => 'nullable|integer',
    ]);

    $producto->update($datos);

    return redirect('/productos')->with('mensaje', 'Producto actualizado correctamente');
}

// Eliminar un producto
public function destroy($id)
{
    $producto = Producto::findOrFail($id);

    $producto->delete();

    return redirect('/productos')->with('mensaje', 'Producto eliminado correctamente');
}

}

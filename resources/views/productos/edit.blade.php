<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto - INPET</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <h1>Editar producto</h1>

    <form action="{{ route('productos.update', $producto->id_producto) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre del producto:</label>
        <input type="text" name="nombre" value="{{ $producto->nombre }}" required>

        <label>Código de barras:</label>
        <input type="text" name="codigo_barras" value="{{ $producto->codigo_barras }}" required>

        <label>Descripción:</label>
        <textarea name="descripcion">{{ $producto->descripcion }}</textarea>

        <label>Imagen (URL):</label>
        <input type="text" name="imagen_url" value="{{ $producto->imagen_url }}">

        <label>Precio de compra:</label>
        <input type="number" name="precio_compra" step="0.01" value="{{ $producto->precio_compra }}" required>

        <label>Precio de venta:</label>
        <input type="number" name="precio_venta" step="0.01" value="{{ $producto->precio_venta }}" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" value="{{ $producto->cantidad }}" required>

        <label>Fecha de entrega:</label>
        <input type="date" name="fecha_entrega" value="{{ \Carbon\Carbon::parse($producto->fecha_entrega)->format('Y-m-d') }}" required>

        <label>Fecha de vencimiento:</label>
        <input type="date" name="fecha_vencimiento" value="{{ $producto->fecha_vencimiento }}">

        <label>Proveedor:</label>
        <input type="number" name="id_proveedor" value="{{ $producto->id_proveedor }}">

        <label>Categoría:</label>
        <input type="number" name="id_categoria" value="{{ $producto->id_categoria }}">

        <label>Especie:</label>
        <input type="number" name="id_especie" value="{{ $producto->id_especie }}">

        <button type="submit">Actualizar producto</button>

    </form>

</body>
</html>
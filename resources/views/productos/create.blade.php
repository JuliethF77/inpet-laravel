<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar producto - INPET</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <h1>Registrar nuevo producto</h1>

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf

        <label>Nombre del producto:</label>
        <input type="text" name="nombre" required>

        <label>Código de barras:</label>
        <input type="text" name="codigo_barras" required>

        <label>Descripción:</label>
        <textarea name="descripcion"></textarea>

        <label>Imagen (URL):</label>
        <input type="text" name="imagen_url">

        <label>Precio de compra:</label>
        <input type="number" name="precio_compra" step="0.01" required>

        <label>Precio de venta:</label>
        <input type="number" name="precio_venta" step="0.01" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required>

        <label>Fecha de entrega:</label>
        <input type="date" name="fecha_entrega">

        <label>Fecha de vencimiento:</label>
        <input type="date" name="fecha_vencimiento">

        <label>Proveedor:</label>
        <input type="number" name="id_proveedor">

        <label>Categoría:</label>
        <input type="number" name="id_categoria">

        <label>Especie:</label>
        <input type="number" name="id_especie">

        <button type="submit">Guardar producto</button>

    </form>

</body>
</html>
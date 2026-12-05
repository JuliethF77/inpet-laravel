<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - INPET</title>
</head>
<body>

    <h1>Inventario de productos INPET</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Código de barras</th>
                <th>Precio de venta</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->id_producto }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->codigo_barras }}</td>
                    <td>{{ $producto->precio_venta }}</td>
                    <td>{{ $producto->cantidad }}</td>
                    <td>{{ $producto->estado }}</td>
                    <td>
    <a href="{{ route('productos.edit', $producto->id_producto) }}">
        Editar
    </a>

    <form action="{{ route('productos.destroy', $producto->id_producto) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit" onclick="return confirm('¿Estás segura de eliminar este producto?')">
        Eliminar
    </button>
</form>

</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

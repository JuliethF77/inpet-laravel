<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedores - INPET</title>
</head>
<body>

    <h1>Proveedores registrados en INPET</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>NIT</th>
                <th>Correo</th>
                <th>Ciudad</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->id_proveedor }}</td>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->telefono }}</td>
                    <td>{{ $proveedor->direccion }}</td>
                    <td>{{ $proveedor->nit }}</td>
                    <td>{{ $proveedor->correo }}</td>
                    <td>{{ $proveedor->ciudad }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas - INPET</title>
</head>
<body>

    <h1>Ventas registradas en INPET</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID de venta</th>
                <th>Fecha</th>
                <th>Monto final</th>
                <th>Método de pago</th>
                <th>Estado</th>
                <th>ID empleado</th>
                <th>ID cliente</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($ventas as $venta)
                <tr>
                    <td>{{ $venta->id_venta }}</td>
                    <td>{{ $venta->fecha_venta }}</td>
                    <td>{{ $venta->monto_final }}</td>
                    <td>{{ $venta->metodo_pago }}</td>
                    <td>{{ $venta->estado }}</td>
                    <td>{{ $venta->id_empleado }}</td>
                    <td>{{ $venta->id_cliente }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

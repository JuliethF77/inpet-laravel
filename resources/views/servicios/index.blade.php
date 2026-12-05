<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - INPET</title>
</head>
<body>

    <h1>Servicios ofrecidos por INPET</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Costo</th>
                <th>Duración estimada</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($servicios as $servicio)
                <tr>
                    <td>{{ $servicio->id_servicio }}</td>
                    <td>{{ $servicio->descripcion }}</td>
                    <td>{{ $servicio->costo }}</td>
                    <td>{{ $servicio->duracion_estimada }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

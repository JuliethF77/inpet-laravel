<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especies - INPET</title>
</head>
<body>

    <h1>Especies de mascotas INPET</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($especies as $especie)
                <tr>
                    <td>{{ $especie->id_especie }}</td>
                    <td>{{ $especie->nombre }}</td>
                    <td>{{ $especie->estado }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

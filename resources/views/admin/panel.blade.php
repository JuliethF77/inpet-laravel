<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - INPET</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
</head>
<body>

    <header class="barra-panel">
        <div>
            <img src="{{ asset('img/logo.png') }}" alt="Logo INPET" width="50">
            <strong>INPET · Panel</strong>
        </div>

        <div>
            Hola, <strong>{{ session('nombre') }}</strong>
            ({{ session('rol') }})

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-salir">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <main class="contenido-panel">
        <h1>Bienvenido al panel de INPET</h1>
        <p>Desde aquí se administra la tienda.</p>

        <div class="opciones-panel">
            <a href="{{ url('/productos') }}" class="opcion">📦 Productos</a>

            <a href="#" class="opcion">
                📊 Reportes<br>
                <small>Próximamente</small>
            </a>

            <a href="{{ url('/') }}" class="opcion">🏪 Ver la tienda</a>
        </div>
    </main>

</body>
</html>

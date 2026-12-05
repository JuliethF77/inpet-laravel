<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - INPET</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="fondo-login">

    <div class="modal-login-caja">

        <a href="{{ url('/') }}" class="modal-login-cerrar"
           aria-label="Volver a la tienda">✕</a>

        <h2>Inicia sesión 🐾</h2>

        <form method="POST" action="{{ route('login') }}" class="vista-auth">
            @csrf

            <label>Correo electrónico
                <input type="email" name="correo" required>
            </label>

            <label>Contraseña
                <input type="password" name="contrasena" required>
            </label>

            @if ($errors->any())
                <p class="login-error">{{ $errors->first() }}</p>
            @endif

            <button type="submit" class="btn-registrar">Entrar</button>
        </form>

        <p class="login-links">
            <a href="{{ url('/') }}">← Volver a la tienda</a>
        </p>

    </div>

</body>
</html>

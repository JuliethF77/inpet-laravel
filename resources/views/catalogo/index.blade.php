<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPET Pet Shop</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <!-- Cinta de aviso -->
    <div class="top-bar">
        Envíos gratis en compras superiores a $100.000
    </div>

    <!-- Encabezado -->
    <header class="header-main">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Logo inpet" width="100">
            INPET <span>🐾 Pet Shop 🐾</span>
        </div>

        <div class="search-container">
            <form class="search-form" onsubmit="buscarProductos(event)">
                <input type="search" id="search-input" name="q"
                    placeholder="Buscar productos..." class="search-input" required>

                <button type="submit" class="search-button" aria-label="Buscar">
                    <svg viewBox="0 0 24 24">
                        <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="header-actions">
            <button class="btn-agendar">📅 Agendar cita</button>

            <button type="button" class="btn-carrito" onclick="toggleModalCarrito()">
    🛒 Carrito (<span id="cart-count">0</span>)
</button>

            <div class="login-zona">
                <a href="{{ url('/login') }}" class="btn-login" style="text-decoration: none;">
                    👤 Inicia sesión
                </a>
            </div>
        </div>
    </header>

    <!-- Banner -->
    <div class="banner">
        <img src="{{ asset('img/banner2.jfif') }}" alt="Banner INPET">
    </div>


<!-- Menú con Dropdown -->
<nav class="nav-categories">
    <div class="dropdown">
        <button class="btn-todas-cat" onclick="toggleDropdown()">
            ☰ Todas las categorías ▾
        </button>

        <div class="dropdown-content" id="dropdownMenu">
            <a href="#" onclick="filtrarPorSubcategoria('alimentos'); toggleDropdown(); return false;">🍖 Alimentos</a>
            <a href="#" onclick="filtrarPorSubcategoria('accesorios'); toggleDropdown(); return false;">🦴 Accesorios</a>
            <a href="#" onclick="filtrarPorSubcategoria('juguetes'); toggleDropdown(); return false;">🧸 Juguetes</a>
            <a href="#" onclick="filtrarPorSubcategoria('higiene'); toggleDropdown(); return false;">🧼 Higiene</a>
            <a href="#" onclick="filtrarPorSubcategoria('salud'); toggleDropdown(); return false;">💊 Salud</a>
            <a href="#" onclick="filtrarPorSubcategoria('snacks'); toggleDropdown(); return false;">🥩 Snacks</a>
        </div>
    </div>

    <a href="#perros">🐶 Perros</a>
    <a href="#gatos">🐱 Gatos</a>
    <a href="#peces">🐠 Peces</a>
    <a href="#aves">🦜 Aves</a>
    <a href="#pequenos">🐹 Pequeños animales</a>
</nav>

<!-- Barra de resultados de búsqueda -->
<div class="barra-resultados" id="barraResultados">
    <span id="textoResultados"></span>
    <button class="btn-limpiar-busqueda" onclick="limpiarBusqueda()">
        ✕ Quitar filtro
    </button>
</div>


<!-- 1. PERROS -->
<section class="seccion-categoria" id="perros">
    <h2 class="titulo-categoria">Perros</h2>

    <p class="subtitulo-categoria">
        Todo lo que tu perro necesita para comer bien, jugar y estar sano
    </p>

    <div class="grid-productos">
        @foreach ($perros as $producto)
            <div class="tarjeta-producto">

                <span class="etiqueta-subcategoria">
                    {{ $producto->categoria->nombre }}
                </span>

                <img
                    src="{{ $producto->imagen_url }}"
                    alt="{{ $producto->nombre }}"
                    class="imagen-producto"
                >

                <h3 class="nombre-producto">
                    {{ $producto->nombre }}
                </h3>

                <div class="precio-producto">
                    ${{ number_format($producto->precio_venta, 0, ',', '.') }} COP
                </div>

              <div class="acciones-producto">

    <button
        type="button"
        class="btn-consultar"
        onclick="consultarProducto(this)"
        data-nombre="{{ $producto->nombre }}"
        data-descripcion="{{ $producto->descripcion }}"
        data-imagen="{{ $producto->imagen_url }}"
        data-precio="{{ $producto->precio_venta }}">
        Consultar producto
    </button>

    <button
        type="button"
        class="btn-agregar-carrito"
        onclick="agregarAlCarrito(
            this.dataset.nombre,
            Number(this.dataset.precio)
        )"
        data-nombre="{{ $producto->nombre }}"
        data-precio="{{ $producto->precio_venta }}">
        Agregar al carrito
    </button>

</div>

            </div>
        @endforeach
    </div>
</section>


<!-- 2. GATOS -->
<section class="seccion-categoria" id="gatos">
    <h2 class="titulo-categoria">Gatos</h2>

    <p class="subtitulo-categoria">
        Comodidad, higiene y deliciosos alimentos para tu gato
    </p>

    <div class="grid-productos">
        @foreach ($gatos as $producto)
            <div class="tarjeta-producto">

                <span class="etiqueta-subcategoria">
                    {{ $producto->categoria->nombre }}
                </span>

                <img
                    src="{{ $producto->imagen_url }}"
                    alt="{{ $producto->nombre }}"
                    class="imagen-producto"
                >

                <h3 class="nombre-producto">
                    {{ $producto->nombre }}
                </h3>

                <div class="precio-producto">
                    ${{ number_format($producto->precio_venta, 0, ',', '.') }} COP
                </div>

               <div class="acciones-producto">

    <button
        type="button"
        class="btn-consultar"
        onclick="consultarProducto(this)"
        data-nombre="{{ $producto->nombre }}"
        data-descripcion="{{ $producto->descripcion }}"
        data-imagen="{{ $producto->imagen_url }}"
        data-precio="{{ $producto->precio_venta }}">
        Consultar producto
    </button>

    <button
        type="button"
        class="btn-agregar-carrito"
        onclick="agregarAlCarrito(
            this.dataset.nombre,
            Number(this.dataset.precio)
        )"
        data-nombre="{{ $producto->nombre }}"
        data-precio="{{ $producto->precio_venta }}">
        Agregar al carrito
    </button>

</div>

            </div>
        @endforeach
    </div>
</section>


<!-- 3. PECES -->
<section class="seccion-categoria" id="peces">
    <h2 class="titulo-categoria">Peces</h2>

    <p class="subtitulo-categoria">
        Lo que necesitas para un acuario limpio, bonito y saludable
    </p>

    <div class="grid-productos">
        @foreach ($peces as $producto)
            <div class="tarjeta-producto">

                <span class="etiqueta-subcategoria">
                    {{ $producto->categoria->nombre }}
                </span>

                <img
                    src="{{ $producto->imagen_url }}"
                    alt="{{ $producto->nombre }}"
                    class="imagen-producto"
                >

                <h3 class="nombre-producto">
                    {{ $producto->nombre }}
                </h3>

                <div class="precio-producto">
                    ${{ number_format($producto->precio_venta, 0, ',', '.') }} COP
                </div>

              <div class="acciones-producto">

    <button
        type="button"
        class="btn-consultar"
        onclick="consultarProducto(this)"
        data-nombre="{{ $producto->nombre }}"
        data-descripcion="{{ $producto->descripcion }}"
        data-imagen="{{ $producto->imagen_url }}"
        data-precio="{{ $producto->precio_venta }}">
        Consultar producto
    </button>

    <button
        type="button"
        class="btn-agregar-carrito"
        onclick="agregarAlCarrito(
            this.dataset.nombre,
            Number(this.dataset.precio)
        )"
        data-nombre="{{ $producto->nombre }}"
        data-precio="{{ $producto->precio_venta }}">
        Agregar al carrito
    </button>

</div>

            </div>
        @endforeach
    </div>
</section>


<!-- 4. AVES -->
<section class="seccion-categoria" id="aves">
    <h2 class="titulo-categoria">Aves</h2>

    <p class="subtitulo-categoria">
        Alimento y diversión para canarios, periquitos y más
    </p>

    <div class="grid-productos">
        @foreach ($aves as $producto)
            <div class="tarjeta-producto">

                <span class="etiqueta-subcategoria">
                    {{ $producto->categoria->nombre }}
                </span>

                <img
                    src="{{ $producto->imagen_url }}"
                    alt="{{ $producto->nombre }}"
                    class="imagen-producto"
                >

                <h3 class="nombre-producto">
                    {{ $producto->nombre }}
                </h3>

                <div class="precio-producto">
                    ${{ number_format($producto->precio_venta, 0, ',', '.') }} COP
                </div>

               <div class="acciones-producto">

    <button
        type="button"
        class="btn-consultar"
        onclick="consultarProducto(this)"
        data-nombre="{{ $producto->nombre }}"
        data-descripcion="{{ $producto->descripcion }}"
        data-imagen="{{ $producto->imagen_url }}"
        data-precio="{{ $producto->precio_venta }}">
        Consultar producto
    </button>

    <button
        type="button"
        class="btn-agregar-carrito"
        onclick="agregarAlCarrito(
            this.dataset.nombre,
            Number(this.dataset.precio)
        )"
        data-nombre="{{ $producto->nombre }}"
        data-precio="{{ $producto->precio_venta }}">
        Agregar al carrito
    </button>

</div>

            </div>
        @endforeach
    </div>
</section>


<!-- 5. PEQUEÑOS ANIMALES -->
<section class="seccion-categoria" id="pequenos">
    <h2 class="titulo-categoria">Pequeños Animales</h2>

    <p class="subtitulo-categoria">
        Ejercicio, descanso y alimentos para tus pequeños compañeros
    </p>

    <div class="grid-productos">
        @foreach ($pequenos as $producto)
            <div class="tarjeta-producto">

                <span class="etiqueta-subcategoria">
                    {{ $producto->categoria->nombre }}
                </span>

                <img
                    src="{{ $producto->imagen_url }}"
                    alt="{{ $producto->nombre }}"
                    class="imagen-producto"
                >

                <h3 class="nombre-producto">
                    {{ $producto->nombre }}
                </h3>

                <div class="precio-producto">
                    ${{ number_format($producto->precio_venta, 0, ',', '.') }} COP
                </div>

              <div class="acciones-producto">

    <button
        type="button"
        class="btn-consultar"
        onclick="consultarProducto(this)"
        data-nombre="{{ $producto->nombre }}"
        data-descripcion="{{ $producto->descripcion }}"
        data-imagen="{{ $producto->imagen_url }}"
        data-precio="{{ $producto->precio_venta }}">
        Consultar producto
    </button>

    <button
        type="button"
        class="btn-agregar-carrito"
        onclick="agregarAlCarrito(
            this.dataset.nombre,
            Number(this.dataset.precio)
        )"
        data-nombre="{{ $producto->nombre }}"
        data-precio="{{ $producto->precio_venta }}">
        Agregar al carrito
    </button>

</div>

            </div>
        @endforeach
    </div>
</section>

<!-- Ventana de información del producto -->
<div id="modalProducto" class="modal-producto">

    <div class="contenido-modal-producto">

        <button
            type="button"
            class="cerrar-modal"
            onclick="cerrarModalProducto()">
            &times;
        </button>

        <img id="modalImagen" src="" alt="Imagen del producto">

        <div class="informacion-modal">

            <h2 id="modalNombre"></h2>

            <p id="modalDescripcion"></p>

            <p class="precio-producto" id="modalPrecio"></p>

            <button
                type="button"
                class="btn-agregar-carrito"
                id="modalAgregarCarrito">
                Agregar al carrito
            </button>

        </div>

    </div>

</div>

<!-- Ventana del carrito -->
<div id="modalCarrito" class="modal-producto">

    <div class="contenido-modal-producto carrito-contenido">

        <button
            type="button"
            class="cerrar-modal"
            onclick="toggleModalCarrito()">
            &times;
        </button>

        <div class="informacion-modal">

            <h2>Mi carrito de compras 🛒</h2>

            <div id="lista-carrito">
                <p>Tu carrito está vacío.</p>
            </div>

            <h3>
                Total:
                <span id="total-precio">$0 COP</span>
            </h3>

            <button
                type="button"
                class="btn-agregar-carrito"
                onclick="enviarPedidoWhatsApp()">
                Realizar pedido por WhatsApp
            </button>

        </div>

    </div>

</div>

<!-- Mensaje cuando la búsqueda no encuentra nada -->
<div class="sin-resultados" id="sinResultados">
    😕 No encontramos productos que coincidan con tu búsqueda.
</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

// Lógica del Menú Desplegable
        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("show");
        }

        window.onclick = function(event) {
            const modal = document.getElementById("modalCarrito");
            if (event.target === modal) {
                modal.style.display = "none";
            }
            if (!event.target.matches('.btn-todas-cat')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        // Lógica de filtrado (compartida entre búsqueda por texto y filtro por subcategoría)
        function aplicarFiltro(predicado, etiquetaResultado) {
            const secciones = document.querySelectorAll(".seccion-categoria");
            const barraResultados = document.getElementById("barraResultados");
            const textoResultados = document.getElementById("textoResultados");
            const sinResultados = document.getElementById("sinResultados");

            let totalCoincidencias = 0;

            secciones.forEach(seccion => {
                const tarjetas = seccion.querySelectorAll(".tarjeta-producto");
                let coincidenciasEnSeccion = 0;

                tarjetas.forEach(tarjeta => {
                    const coincide = predicado(tarjeta);
                    tarjeta.classList.toggle("oculto", !coincide);
                    if (coincide) coincidenciasEnSeccion++;
                });

                totalCoincidencias += coincidenciasEnSeccion;
                seccion.classList.toggle("oculto", coincidenciasEnSeccion === 0);
            });

            barraResultados.classList.add("visible");
            textoResultados.textContent = totalCoincidencias > 0
                ? `Se encontraron ${totalCoincidencias} producto(s) ${etiquetaResultado}`
                : `Sin resultados ${etiquetaResultado}`;

            sinResultados.classList.toggle("visible", totalCoincidencias === 0);

            if (totalCoincidencias > 0) {
                const primeraSeccionVisible = document.querySelector(".seccion-categoria:not(.oculto)");
                if (primeraSeccionVisible) {
                    primeraSeccionVisible.scrollIntoView({ behavior: "smooth", block: "start" });
                } else {
                    window.scrollTo({ top: document.getElementById("barraResultados").offsetTop - 20, behavior: "smooth" });
                }
            }
        }

        // Lógica de Búsqueda por texto (nombre, descripción o categoría)
        function buscarProductos(event) {
            event.preventDefault();
            const termino = document.getElementById("search-input").value.trim().toLowerCase();

            if (termino === "") {
                limpiarBusqueda();
                return;
            }

            aplicarFiltro(tarjeta => {
                const nombre = tarjeta.querySelector(".nombre-producto").textContent.toLowerCase();
                const descripcion = tarjeta.querySelector(".descripcion-producto").textContent.toLowerCase();
                const categoria = tarjeta.querySelector(".etiqueta-subcategoria").textContent.toLowerCase();
                return nombre.includes(termino) || descripcion.includes(termino) || categoria.includes(termino);
            }, `para "${termino}"`);
        }

        // Filtro por subcategoría (Accesorios / Higiene y Salud / Snacks) desde el menú desplegable
        function filtrarPorSubcategoria(subcategoria) {
            document.getElementById("search-input").value = "";
            aplicarFiltro(tarjeta => {
                const categoria = tarjeta.querySelector(".etiqueta-subcategoria").textContent.trim().toLowerCase();
                return categoria === subcategoria;
            }, `en "${subcategoria}"`);
        }

        function limpiarBusqueda() {
            document.getElementById("search-input").value = "";
            document.querySelectorAll(".seccion-categoria").forEach(s => s.classList.remove("oculto"));
            document.querySelectorAll(".tarjeta-producto").forEach(t => t.classList.remove("oculto"));
            document.getElementById("barraResultados").classList.remove("visible");
            document.getElementById("sinResultados").classList.remove("visible");
        }

        // Lógica del Carrito
        let carrito = [];

        function agregarAlCarrito(nombre, precio) {
            carrito.push({ nombre, precio });
            actualizarCarrito();
            alert(`¡${nombre} agregado al carrito!`);
        }

        function eliminarDelCarrito(index) {
            carrito.splice(index, 1);
            actualizarCarrito();
        }

      function actualizarCarrito() {
    const contenedorLista = document.getElementById("lista-carrito");
    const contador = document.getElementById("cart-count");
    const totalElemento = document.getElementById("total-precio");

    contador.innerText = carrito.length;

    if (carrito.length === 0) {
        contenedorLista.innerHTML = "<p>El carrito está vacío.</p>";
        totalElemento.innerText = "$0 COP";
        return;
    }

    contenedorLista.innerHTML = "";
    let total = 0;

    carrito.forEach((producto, index) => {
        total += producto.precio;

        contenedorLista.innerHTML += `
            <div class="item-carrito">
                <div>
                    <strong>${producto.nombre}</strong><br>
                    <small>$${producto.precio.toLocaleString('es-CO')} COP</small>
                </div>
                <button class="btn-eliminar" onclick="eliminarDelCarrito(${index})">
                    X
                </button>
            </div>
        `;
    });

    totalElemento.innerText = "$" + total.toLocaleString('es-CO') + " COP";
}

        function toggleModalCarrito() {
            const modal = document.getElementById("modalCarrito");
            modal.style.display = modal.style.display === "flex" ? "none" : "flex";
        }

        function enviarPedidoWhatsApp() {
            if (carrito.length === 0) {
                alert("Tu carrito está vacío.");
                return;
            }

            let mensaje = "¡Hola! Quisiera realizar el siguiente pedido en INPET:\n\n";
            let total = 0;

            carrito.forEach((prod, i) => {
                mensaje += `${i + 1}. ${prod.nombre} - $${prod.precio.toLocaleString('es-CO')} COP\n`;
                total += prod.precio;
            });

            mensaje += `\n*Total a pagar:* $${total.toLocaleString('es-CO')} COP`;

            const telefono = "573175685135"; // Reemplaza por tu número de teléfono real
            const url = `https://api.whatsapp.com/send?phone=${telefono}&text=${encodeURIComponent(mensaje)}`;

            window.open(url, "_blank");
        }

        // Mostrar información del producto
function consultarProducto(boton) {

    const nombre = boton.dataset.nombre;
    const descripcion = boton.dataset.descripcion;
    const imagen = boton.dataset.imagen;
    const precio = Number(boton.dataset.precio);

    document.getElementById('modalNombre').textContent = nombre;

    document.getElementById('modalDescripcion').textContent = descripcion;

    document.getElementById('modalImagen').src = imagen;

    document.getElementById('modalPrecio').textContent =
        '$' + precio.toLocaleString('es-CO') + ' COP';

    // Configurar el botón para agregar este producto al carrito
    const botonCarrito = document.getElementById('modalAgregarCarrito');

    botonCarrito.onclick = function () {
        agregarAlCarrito(nombre, precio);
    };

    // Mostrar la ventana
    document.getElementById('modalProducto').style.display = 'flex';
}

// Cerrar la ventana de información
function cerrarModalProducto() {
    document.getElementById('modalProducto').style.display = 'none';
}
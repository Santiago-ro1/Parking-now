document.addEventListener('DOMContentLoaded', () => {
    const btnToggle = document.getElementById('btn-toggle-vehiculo');
    const panel = document.getElementById('panel-vehiculo');
    const btnCerrar = document.getElementById('cerrar-panel-vehiculo');
    const btnAceptar = document.getElementById('btn-aceptar-vehiculo');
    const wrapper = document.querySelector('.selector-vehiculo-wrapper');

    const botonesTipo = document.querySelectorAll('.opcion-tipo');
    const iconoBarra = document.getElementById('icono-vehiculo-barra');
    const resumenTexto = document.getElementById('resumen-vehiculo-texto');

    const selectMarca = document.getElementById('select-marca-panel');
    const contenedorOtraMarca = document.getElementById('contenedor-otra-marca');
    const inputOtraMarca = document.getElementById('input-otra-marca');
    const insigniaMarca = document.getElementById('insignia-marca-panel');
    const subtituloMarca = document.getElementById('subtitulo-marca-panel');

    const inputModelo = document.getElementById('input-modelo-panel');
    const inputAnio = document.getElementById('input-anio-panel');
    const inputPlaca = document.getElementById('input-placa-panel');
    const inputColor = document.getElementById('input-color-panel');
    const inputEstado = document.getElementById('input-estado-vehiculo');

    const hiddenVehiculo = document.getElementById('vehiculo');
    const hiddenMarca = document.getElementById('vehiculo-marca-valor');
    const hiddenModelo = document.getElementById('vehiculo-modelo-valor');
    const hiddenAnio = document.getElementById('vehiculo-anio-valor');
    const hiddenPlaca = document.getElementById('vehiculo-placa-valor');
    const hiddenColor = document.getElementById('vehiculo-color-valor');
    const hiddenEstado = document.getElementById('vehiculo-estado-valor');

    if (!btnToggle || !panel) return;

    const marcasPorTipo = {
        Carro: [
            'Chevrolet',
            'Mazda',
            'Renault',
            'Toyota',
            'Kia',
            'Nissan',
            'Hyundai',
            'Volkswagen',
            'Ford',
            'Suzuki',
            'Otra'
        ],
        Moto: [
            'Yamaha',
            'Honda',
            'Suzuki',
            'Bajaj',
            'AKT',
            'TVS',
            'Hero',
            'Kawasaki',
            'KTM',
            'Otra'
        ]
    };

    function abrirPanel() {
        panel.hidden = false;
        btnToggle.setAttribute('aria-expanded', 'true');
    }

    function cerrarPanel() {
        panel.hidden = true;
        btnToggle.setAttribute('aria-expanded', 'false');
    }

    function obtenerMarcaActual() {
        if (!selectMarca) return '';
        if (selectMarca.value === 'Otra') {
            return (inputOtraMarca?.value || '').trim();
        }
        return (selectMarca.value || '').trim();
    }

    function actualizarInsigniaMarca() {
        const esOtra = selectMarca?.value === 'Otra';
        const marcaReal = obtenerMarcaActual();

        if (contenedorOtraMarca) {
            contenedorOtraMarca.hidden = !esOtra;
        }

        insigniaMarca.textContent = marcaReal ? marcaReal.slice(0, 2).toUpperCase() : 'VH';
        subtituloMarca.textContent = esOtra
            ? (marcaReal ? `Otra marca: ${marcaReal}` : 'Ingresa el nombre de la marca')
            : 'Marca seleccionada';
    }

    function cargarMarcasSegunTipo(tipo) {
        if (!selectMarca) return;
        const lista = marcasPorTipo[tipo] || marcasPorTipo.Carro;

        selectMarca.innerHTML = '';
        lista.forEach((marca) => {
            const option = document.createElement('option');
            option.value = marca;
            option.textContent = marca;
            selectMarca.appendChild(option);
        });

        selectMarca.value = lista[0];
        if (inputOtraMarca) inputOtraMarca.value = '';
        actualizarInsigniaMarca();
    }

    function sincronizarResumen() {
        const tipo = hiddenVehiculo.value || 'Carro';
        const marca = obtenerMarcaActual();
        const modelo = (inputModelo?.value || '').trim();

        hiddenMarca.value = marca;
        hiddenModelo.value = modelo;
        hiddenAnio.value = (inputAnio?.value || '').trim();
        hiddenPlaca.value = (inputPlaca?.value || '').trim().toUpperCase();
        hiddenColor.value = (inputColor?.value || '').trim();
        hiddenEstado.value = (inputEstado?.value || '').trim();

        const detalle = [marca, modelo].filter(Boolean).join(' ');
        resumenTexto.textContent = detalle ? `${tipo} · ${detalle}` : tipo;
    }

    btnToggle.addEventListener('click', (e) => {
        e.preventDefault();
        const estaAbierto = btnToggle.getAttribute('aria-expanded') === 'true';
        if (estaAbierto) {
            cerrarPanel();
        } else {
            abrirPanel();
        }
    });

    btnCerrar?.addEventListener('click', (e) => {
        e.stopPropagation();
        cerrarPanel();
    });

    btnAceptar?.addEventListener('click', (e) => {
        e.preventDefault();
        sincronizarResumen();
        cerrarPanel();
    });

    document.addEventListener('click', (e) => {
        if (wrapper && !wrapper.contains(e.target)) {
            cerrarPanel();
        }
    });

    botonesTipo.forEach((btn) => {
        btn.addEventListener('click', () => {
            botonesTipo.forEach((b) => b.classList.remove('activo'));
            btn.classList.add('activo');

            const tipo = btn.dataset.tipo || 'Carro';
            const icono = btn.dataset.icono || 'fa-car';

            hiddenVehiculo.value = tipo;
            if (iconoBarra) {
                iconoBarra.className = `fa-solid ${icono}`;
            }

            cargarMarcasSegunTipo(tipo);
            sincronizarResumen();
        });
    });

    selectMarca?.addEventListener('change', () => {
        actualizarInsigniaMarca();
        if (selectMarca.value === 'Otra') {
            inputOtraMarca?.focus();
        }
        sincronizarResumen();
    });

    inputOtraMarca?.addEventListener('input', () => {
        actualizarInsigniaMarca();
        sincronizarResumen();
    });

    [inputModelo, inputAnio, inputPlaca, inputColor, inputEstado].forEach((campo) => {
        campo?.addEventListener('input', sincronizarResumen);
    });

    actualizarInsigniaMarca();
    sincronizarResumen();

    // Leer vehículo guardado en sessionStorage desde el dashboard o modal
   try {
    const raw = sessionStorage.getItem('vehiculoNuevo');
    if (raw) {
        const v = JSON.parse(raw);
        if (v) {
            const tipo = v.tipo_vehiculo || v.tipo || hiddenVehiculo.value || 'Carro';
            hiddenVehiculo.value = tipo;

            botonesTipo.forEach((b) => {
                const activo = b.dataset.tipo === tipo;
                b.classList.toggle('activo', activo);
                if (activo && iconoBarra && b.dataset.icono) {
                    iconoBarra.className = `fa-solid ${b.dataset.icono}`;
                }
            });

            cargarMarcasSegunTipo(tipo);

            if (v.marca && selectMarca) {
                const existe = Array.from(selectMarca.options).some((opt) => opt.value === v.marca);
                if (existe) {
                    selectMarca.value = v.marca;
                    if (inputOtraMarca) inputOtraMarca.value = '';
                } else {
                    selectMarca.value = 'Otra';
                    if (inputOtraMarca) inputOtraMarca.value = v.marca;
                }
            }

            const lineaOModelo = v.linea || v.modelo || '';
            if (inputModelo) {
                inputModelo.value = lineaOModelo;
            }
            if (inputAnio && v.anio) inputAnio.value = v.anio;
            if (inputPlaca && v.placa) inputPlaca.value = String(v.placa).toUpperCase();
            if (inputColor && v.color) inputColor.value = v.color;

            actualizarInsigniaMarca();
            sincronizarResumen();
        }
    }
} catch (err) {
    console.error('Error leyendo vehiculoNuevo de sessionStorage:', err);
}
    //Parqueadero carga
    // Leer datos del parqueadero y búsqueda guardados desde Dashboard_usuario
        try {
        const rawBusqueda = localStorage.getItem('busquedaActual');
        const rawParq = sessionStorage.getItem('parqueaderoSeleccionado');
        const rawTop3 = sessionStorage.getItem('top3Parqueaderos');

        const busqueda = rawBusqueda ? JSON.parse(rawBusqueda) : null;
        const parqueaderoSel = rawParq ? JSON.parse(rawParq) : null;
        const top3Parq = rawTop3 ? JSON.parse(rawTop3) : [];

        // 1. Prellenar búsqueda (zona, fecha y hora)
        const inputUbicacion = document.getElementById('ubicacion');
        const inputFecha = document.getElementById('fecha');
        const inputHora = document.getElementById('hora');

        if (busqueda) {
            if (inputUbicacion && !inputUbicacion.value && busqueda.zona) {
                inputUbicacion.value = busqueda.zona;
            }
            if (inputFecha && !inputFecha.value && busqueda.fecha) {
                inputFecha.value = busqueda.fecha;
            }
            if (inputHora && !inputHora.value && busqueda.hora) {
                inputHora.value = busqueda.hora;
            }
        }

        // 2. Actualizar el panel de detalle derecho si llegó un parqueadero seleccionado
        const objetivoDetalle = parqueaderoSel || (Array.isArray(top3Parq) && top3Parq.length > 0 ? top3Parq[0] : null);

        if (objetivoDetalle) {
            const nombreEl = document.getElementById('nombre-detalle');
            const direccionEl = document.getElementById('direccion-detalle');
            const espaciosEl = document.getElementById('espacios-detalle');
            const precioEl = document.getElementById('precio-detalle');

            if (nombreEl && objetivoDetalle.nombre) {
                nombreEl.textContent = objetivoDetalle.nombre;
            }
            if (direccionEl && objetivoDetalle.zona) {
                direccionEl.textContent = objetivoDetalle.zona;
            }
            if (espaciosEl && objetivoDetalle.capacidad !== undefined) {
                espaciosEl.textContent = objetivoDetalle.capacidad;
            }
            if (precioEl && objetivoDetalle.tarifa) {
                precioEl.innerHTML = `${objetivoDetalle.tarifa} <small>/ hora</small>`;
            }
        }

        // 3. Si quieres que la lista izquierda muestre el top 3 con más capacidad al buscar
        const listaContenedor = document.querySelector('.lista-parqueaderos');
        const cantidadBadge = listaContenedor?.querySelector('.cantidad');

        if (listaContenedor && Array.isArray(top3Parq) && top3Parq.length > 0) {
            const tarjetasActuales = listaContenedor.querySelectorAll('.tarjeta-parqueadero');
            tarjetasActuales.forEach((t) => t.remove());

            const clasesImagen = ['imagen-uno', 'imagen-dos', 'imagen-tres'];

            top3Parq.slice(0, 3).forEach((parq, idx) => {
                const article = document.createElement('article');
                article.className = `tarjeta-parqueadero${idx === 0 ? ' seleccionado' : ''}`;
                article.dataset.id = parq.id || idx + 1;

                const cupos = parq.capacidad ?? 0;
                const tarifaTexto = parq.tarifa ? `${parq.tarifa} <span>/ hora</span>` : 'Tarifa por confirmar';
                const zonaTexto = parq.zona || 'Bogotá';

                article.innerHTML = `
                    <div class="imagen-parqueadero ${clasesImagen[idx] || 'imagen-uno'}">
                        <i class="fa-solid fa-square-parking"></i>
                    </div>
                    <div class="datos-parqueadero">
                        <h2>${parq.nombre}</h2>
                        <p><i class="fa-solid fa-location-dot"></i> ${zonaTexto}</p>
                        <strong>${tarifaTexto}</strong>
                        <small><i class="fa-solid fa-circle"></i> ${cupos} espacios disponibles</small>
                    </div>
                    <button class="ver-parqueadero" type="button" aria-label="Ver ${parq.nombre}">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                `;

                listaContenedor.appendChild(article);
            });

            if (cantidadBadge) {
                cantidadBadge.textContent = `${Math.min(top3Parq.length, 3)} opciones`;
            }
        }
    } catch (err) {
        console.error('Error aplicando datos de búsqueda en Reserva.js:', err);

        //Li parking 3
        const inputUbicacion = document.getElementById('ubicacion');
const nombreDirecto = sessionStorage.getItem('nombreParqueaderoReserva');
let parqSel = null;

try {
    const raw = sessionStorage.getItem('parqueaderoSeleccionado');
    parqSel = raw ? JSON.parse(raw) : null;
} catch (e) {
    parqSel = null;
}

const nombreParaBuscador = nombreDirecto || parqSel?.nombre || '';
if (inputUbicacion && nombreParaBuscador) {
    inputUbicacion.value = nombreParaBuscador;
    sessionStorage.removeItem('nombreParqueaderoReserva');
}

// --- Filtro por zona, ordenamiento (precio / disponibilidad) y selección en panel derecho ---
(() => {
    const listaContenedor = document.querySelector('.lista-parqueaderos');
    const cantidadBadge = listaContenedor?.querySelector('.cantidad');
    const selectOrden = document.getElementById('orden');
    const inputUbicacion = document.getElementById('ubicacion');
    const formBuscador = document.querySelector('form.buscador');

    const nombreDetalle = document.getElementById('nombre-detalle');
    const direccionDetalle = document.getElementById('direccion-detalle');
    const espaciosDetalle = document.getElementById('espacios-detalle');
    const precioDetalle = document.getElementById('precio-detalle');
    const etiquetaDisponible = document.querySelector('.detalle-parqueadero .etiqueta-disponible');

    if (!listaContenedor) return;

    function parsearPrecio(texto) {
        if (!texto) return Number.POSITIVE_INFINITY;
        const limpio = String(texto).replace(/[^\d]/g, '');
        const num = parseInt(limpio, 10);
        return Number.isNaN(num) ? Number.POSITIVE_INFINITY : num;
    }

    function parsearCupos(texto) {
        if (texto === null || texto === undefined) return 0;
        const match = String(texto).match(/\d+/);
        return match ? parseInt(match[0], 10) : 0;
    }

    function obtenerTarjetas() {
        return Array.from(listaContenedor.querySelectorAll('.tarjeta-parqueadero'));
    }

    function actualizarDetalleDesdeTarjeta(tarjeta) {
        if (!tarjeta) return;

        obtenerTarjetas().forEach((t) => t.classList.remove('seleccionado'));
        tarjeta.classList.add('seleccionado');

        const nombre = tarjeta.querySelector('h2')?.textContent.trim() || 'Parqueadero';
        const zona = tarjeta.querySelector('.datos-parqueadero p')?.textContent.trim() || 'Bogotá';
        const precioRaw = tarjeta.querySelector('.datos-parqueadero strong')?.textContent.trim() || '';
        const cuposTexto = tarjeta.querySelector('.datos-parqueadero small')?.textContent.trim() || '0';
        const cupos = parsearCupos(cuposTexto);

        const tarifaNumero = parsearPrecio(precioRaw);
        const tarifaFormateada = Number.isFinite(tarifaNumero)
            ? `$${tarifaNumero.toLocaleString('es-CO')} <small>/ hora</small>`
            : 'Tarifa por confirmar';

        if (nombreDetalle) nombreDetalle.textContent = nombre;
        if (direccionDetalle) direccionDetalle.textContent = zona;
        if (espaciosDetalle) espaciosDetalle.textContent = String(cupos);
        if (precioDetalle) precioDetalle.innerHTML = tarifaFormateada;

        if (etiquetaDisponible) {
            etiquetaDisponible.innerHTML = cupos > 0
                ? '<i class="fa-solid fa-circle"></i> Disponible'
                : '<i class="fa-solid fa-circle"></i> Sin cupos';
        }
    }

    function aplicarFiltroYOrden() {
        const termino = (inputUbicacion?.value || '').trim().toLowerCase();
        const criterio = selectOrden?.value || 'precio';
        const tarjetas = obtenerTarjetas();

        let visibles = 0;

        tarjetas.forEach((tarjeta) => {
            const nombre = (tarjeta.querySelector('h2')?.textContent || '').toLowerCase();
            const zona = (tarjeta.querySelector('.datos-parqueadero p')?.textContent || '').toLowerCase();

            // Prioriza coincidencia por zona, y si no hay en zona, acepta por nombre
            const coincide = !termino || zona.includes(termino) || nombre.includes(termino);
            tarjeta.style.display = coincide ? '' : 'none';
            if (coincide) visibles++;
        });

        const ordenadas = [...tarjetas].sort((a, b) => {
            const cuposA = parsearCupos(a.querySelector('.datos-parqueadero small')?.textContent);
            const cuposB = parsearCupos(b.querySelector('.datos-parqueadero small')?.textContent);
            const precioA = parsearPrecio(a.querySelector('.datos-parqueadero strong')?.textContent);
            const precioB = parsearPrecio(b.querySelector('.datos-parqueadero strong')?.textContent);

            if (criterio === 'disponibilidad') {
                return cuposB - cuposA;
            }
            // Por defecto: menor precio
            return precioA - precioB;
        });

        ordenadas.forEach((tarjeta) => listaContenedor.appendChild(tarjeta));

        if (cantidadBadge) {
            cantidadBadge.textContent = `${visibles} ${visibles === 1 ? 'opción' : 'opciones'}`;
        }

        const primeraVisible = ordenadas.find((t) => t.style.display !== 'none');
        if (primeraVisible) {
            actualizarDetalleDesdeTarjeta(primeraVisible);
        }
    }

    listaContenedor.addEventListener('click', (e) => {
        const tarjeta = e.target.closest('.tarjeta-parqueadero');
        if (!tarjeta) return;
        actualizarDetalleDesdeTarjeta(tarjeta);
    });

    selectOrden?.addEventListener('change', aplicarFiltroYOrden);
    inputUbicacion?.addEventListener('input', aplicarFiltroYOrden);

    formBuscador?.addEventListener('submit', (e) => {
        // Si no tienes aún la ruta POST reservas.store lista, evitamos que recargue en blanco
        if (!formBuscador.dataset.enviarBackend) {
            e.preventDefault();
            aplicarFiltroYOrden();
        }
    });

    // Ejecutar al cargar para aplicar zona inicial y orden por menor precio / disponibilidad
    aplicarFiltroYOrden();
})();

(() => {
    const listaContenedor = document.querySelector('.lista-parqueaderos');
    const cantidadBadge = listaContenedor?.querySelector('.cantidad');
    const selectOrden = document.getElementById('orden');
    const inputUbicacion = document.getElementById('ubicacion');
    const btnBuscarZona = document.getElementById('btn-buscar-zona');
    const formBuscador = document.querySelector('form.buscador');

    const nombreDetalle = document.getElementById('nombre-detalle');
    const direccionDetalle = document.getElementById('direccion-detalle');
    const espaciosDetalle = document.getElementById('espacios-detalle');
    const precioDetalle = document.getElementById('precio-detalle');
    const etiquetaDisponible = document.querySelector('.detalle-parqueadero .etiqueta-disponible');

    if (!listaContenedor) return;

    let timerEscritura = null;

    function normalizar(texto) {
        return String(texto || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function obtenerTarjetas() {
        return Array.from(listaContenedor.querySelectorAll('.tarjeta-parqueadero'));
    }

    function actualizarPanelDerecho(tarjeta) {
        if (!tarjeta) return;

        obtenerTarjetas().forEach((t) => t.classList.remove('seleccionado'));
        tarjeta.classList.add('seleccionado');

        const nombre = tarjeta.dataset.nombre || tarjeta.querySelector('h2')?.textContent.trim() || 'Parqueadero';
        const zona = tarjeta.dataset.zona || tarjeta.querySelector('.datos-parqueadero p')?.textContent.trim() || 'Bogotá';
        const cupos = parseInt(tarjeta.dataset.cupos ?? '0', 10) || 0;
        const precioNum = tarjeta.dataset.precio !== '' ? Number(tarjeta.dataset.precio) : NaN;

        if (nombreDetalle) nombreDetalle.textContent = nombre;
        if (direccionDetalle) direccionDetalle.textContent = zona;
        if (espaciosDetalle) espaciosDetalle.textContent = String(cupos);

        if (precioDetalle) {
            precioDetalle.innerHTML = Number.isFinite(precioNum) && precioNum > 0
                ? `$${precioNum.toLocaleString('es-CO')} <small>/ hora</small>`
                : 'Tarifa por confirmar';
        }

        if (etiquetaDisponible) {
            etiquetaDisponible.innerHTML = cupos > 0
                ? '<i class="fa-solid fa-circle"></i> Disponible'
                : '<i class="fa-solid fa-circle"></i> Sin cupos';
        }
    }

    function aplicarFiltroYOrden() {
        const termino = normalizar(inputUbicacion?.value || '');
        const criterio = selectOrden?.value || 'precio';
        const tarjetas = obtenerTarjetas();

        let coincidencias = tarjetas.filter((t) => {
            if (!termino) return true;
            return normalizar(t.dataset.zona || t.querySelector('.datos-parqueadero p')?.textContent).includes(termino);
        });

        if (termino && coincidencias.length === 0) {
            coincidencias = tarjetas.filter((t) => {
                return normalizar(t.dataset.nombre || t.querySelector('h2')?.textContent).includes(termino);
            });
        }

        const setCoincidencias = new Set(coincidencias);
        tarjetas.forEach((t) => {
            t.style.display = setCoincidencias.has(t) ? '' : 'none';
        });

        const ordenadas = [...tarjetas].sort((a, b) => {
            const cuposA = parseInt(a.dataset.cupos ?? '0', 10) || 0;
            const cuposB = parseInt(b.dataset.cupos ?? '0', 10) || 0;
            const precioA = a.dataset.precio !== '' ? Number(a.dataset.precio) : Number.POSITIVE_INFINITY;
            const precioB = b.dataset.precio !== '' ? Number(b.dataset.precio) : Number.POSITIVE_INFINITY;

            if (criterio === 'disponibilidad') {
                return cuposB - cuposA;
            }
            return precioA - precioB;
        });

        ordenadas.forEach((t) => listaContenedor.appendChild(t));

        const visibles = coincidencias.length;
        if (cantidadBadge) {
            cantidadBadge.textContent = `${visibles} ${visibles === 1 ? 'opción' : 'opciones'}`;
        }

        const primeraVisible = ordenadas.find((t) => t.style.display !== 'none');
        if (primeraVisible) {
            actualizarPanelDerecho(primeraVisible);
        }
    }

    listaContenedor.addEventListener('click', (e) => {
        const tarjeta = e.target.closest('.tarjeta-parqueadero');
        if (tarjeta) actualizarPanelDerecho(tarjeta);
    });

    selectOrden?.addEventListener('change', aplicarFiltroYOrden);

    inputUbicacion?.addEventListener('input', () => {
        clearTimeout(timerEscritura);
        if (!inputUbicacion.value.trim()) {
            aplicarFiltroYOrden();
            return;
        }
        timerEscritura = setTimeout(aplicarFiltroYOrden, 280);
    });

    inputUbicacion?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(timerEscritura);
            aplicarFiltroYOrden();
        }
    });

    btnBuscarZona?.addEventListener('click', () => {
        clearTimeout(timerEscritura);
        aplicarFiltroYOrden();
    });

    formBuscador?.addEventListener('submit', (e) => {
        if (!formBuscador.dataset.enviarBackend) {
            e.preventDefault();
            clearTimeout(timerEscritura);
            aplicarFiltroYOrden();
        }
    });

    aplicarFiltroYOrden();
})();
}
});
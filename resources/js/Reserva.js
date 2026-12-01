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

    const marcasPorTipo = {
        Carro: [
            'Chevrolet', 'Mazda', 'Renault', 'Toyota', 'Kia',
            'Nissan', 'Hyundai', 'Volkswagen', 'Ford', 'Suzuki', 'Otra'
        ],
        Moto: [
            'Yamaha', 'Honda', 'Suzuki', 'Bajaj', 'AKT',
            'TVS', 'Hero', 'Kawasaki', 'KTM', 'Otra'
        ]
    };

    function abrirPanel() {
        if (!panel || !btnToggle) return;
        panel.hidden = false;
        btnToggle.setAttribute('aria-expanded', 'true');
    }

    function cerrarPanel() {
        if (!panel || !btnToggle) return;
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
        if (!insigniaMarca || !subtituloMarca) return;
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
        if (!hiddenVehiculo || !resumenTexto) return;
        const tipo = hiddenVehiculo.value || 'Carro';
        const marca = obtenerMarcaActual();
        const modelo = (inputModelo?.value || '').trim();

        if (hiddenMarca) hiddenMarca.value = marca;
        if (hiddenModelo) hiddenModelo.value = modelo;
        if (hiddenAnio) hiddenAnio.value = (inputAnio?.value || '').trim();
        if (hiddenPlaca) hiddenPlaca.value = (inputPlaca?.value || '').trim().toUpperCase();
        if (hiddenColor) hiddenColor.value = (inputColor?.value || '').trim();
        if (hiddenEstado) hiddenEstado.value = (inputEstado?.value || '').trim();

        const detalle = [marca, modelo].filter(Boolean).join(' ');
        resumenTexto.textContent = detalle ? `${tipo} · ${detalle}` : tipo;
    }

    if (btnToggle && panel) {
        btnToggle.addEventListener('click', (e) => {
            e.preventDefault();
            const estaAbierto = btnToggle.getAttribute('aria-expanded') === 'true';
            estaAbierto ? cerrarPanel() : abrirPanel();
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
    }

    botonesTipo.forEach((btn) => {
        btn.addEventListener('click', () => {
            botonesTipo.forEach((b) => b.classList.remove('activo'));
            btn.classList.add('activo');

            const tipo = btn.dataset.tipo || 'Carro';
            const icono = btn.dataset.icono || 'fa-car';

            if (hiddenVehiculo) hiddenVehiculo.value = tipo;
            if (iconoBarra) iconoBarra.className = `fa-solid ${icono}`;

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
        if (raw && hiddenVehiculo) {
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
                if (inputModelo) inputModelo.value = lineaOModelo;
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

    // Prellenar nombre del parqueadero desde sessionStorage y fecha/hora desde localStorage
    const inputUbicacion = document.getElementById('ubicacion');
    const inputFecha = document.getElementById('fecha');
    const inputHora = document.getElementById('hora');

    let busqueda = null;
    let parqueaderoSel = null;
    let top3Parq = [];

    try {
        const rawBusqueda = localStorage.getItem('busquedaActual');
        const rawParq = sessionStorage.getItem('parqueaderoSeleccionado');
        const rawTop3 = sessionStorage.getItem('top3Parqueaderos');
        const nombreDirecto = sessionStorage.getItem('nombreParqueaderoReserva');

        busqueda = rawBusqueda ? JSON.parse(rawBusqueda) : null;
        parqueaderoSel = rawParq ? JSON.parse(rawParq) : null;
        top3Parq = rawTop3 ? JSON.parse(rawTop3) : [];

        const nombreParqueaderoInicial = (nombreDirecto || parqueaderoSel?.nombre || '').trim();
        if (inputUbicacion && nombreParqueaderoInicial) {
            inputUbicacion.value = nombreParqueaderoInicial;
            sessionStorage.removeItem('nombreParqueaderoReserva');
        }

        if (busqueda) {
            if (inputFecha && !inputFecha.value && busqueda.fecha) {
                inputFecha.value = busqueda.fecha;
            }
            if (inputHora && !inputHora.value && busqueda.hora) {
                inputHora.value = busqueda.hora;
            }
        }
    } catch (err) {
        console.error('Error leyendo datos de búsqueda:', err);
    }

    // Lista de parqueaderos, orden, filtro por nombre y panel de detalle derecho
    const listaContenedor = document.querySelector('.lista-parqueaderos');
    const cantidadBadge = listaContenedor?.querySelector('.cantidad');
    const selectOrden = document.getElementById('orden');
    const formBuscador = document.querySelector('form.buscador');
    const inputIdParqueadero = document.getElementById('input-id-parqueadero');
    const btnReservar = document.getElementById('boton-reservar');

    const nombreDetalle = document.getElementById('nombre-detalle');
    const direccionDetalle = document.getElementById('direccion-detalle');
    const espaciosDetalle = document.getElementById('espacios-detalle');
    const precioDetalle = document.getElementById('precio-detalle');
    const etiquetaDisponible = document.querySelector('.detalle-parqueadero .etiqueta-disponible');

    if (!listaContenedor) return;

    // Si no hay tarjetas renderizadas por Blade y sí hay top3Parq en sessionStorage, las creamos
    if (listaContenedor.querySelectorAll('.tarjeta-parqueadero').length === 0 && Array.isArray(top3Parq) && top3Parq.length > 0) {
        const clasesImagen = ['imagen-uno', 'imagen-dos', 'imagen-tres'];
        top3Parq.slice(0, 3).forEach((parq, idx) => {
            const article = document.createElement('article');
            article.className = 'tarjeta-parqueadero';
            article.dataset.id = parq.id || idx + 1;
            article.dataset.nombre = parq.nombre || '';
            article.dataset.zona = parq.zona || 'Bogotá';
            article.dataset.precio = parq.tarifa || '';
            article.dataset.cupos = String(parq.capacidad ?? 0);

            const cupos = Number(parq.capacidad ?? 0);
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
    }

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

        const id = tarjeta.dataset.id || '';
        const nombre = tarjeta.dataset.nombre || tarjeta.querySelector('h2')?.textContent.trim() || 'Parqueadero';
        const zona = tarjeta.dataset.zona || tarjeta.querySelector('.datos-parqueadero p')?.textContent.trim() || 'Bogotá';
        const cupos = parseInt(tarjeta.dataset.cupos ?? '0', 10) || 0;
        const precioRaw = tarjeta.dataset.precio !== undefined
            ? tarjeta.dataset.precio
            : (tarjeta.querySelector('.datos-parqueadero strong')?.textContent || '');
        const precioNum = Number(String(precioRaw).replace(/[^\d]/g, ''));

        if (nombreDetalle) nombreDetalle.textContent = nombre;
        if (direccionDetalle) direccionDetalle.textContent = zona;
        if (espaciosDetalle) espaciosDetalle.textContent = String(cupos);
        if (inputIdParqueadero) inputIdParqueadero.value = id;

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

        parqueaderoSel = {
            id,
            nombre,
            zona,
            tarifa: Number.isFinite(precioNum) && precioNum > 0 ? precioNum : '',
            capacidad: cupos
        };

        sessionStorage.setItem('parqueaderoSeleccionado', JSON.stringify(parqueaderoSel));
    }

    function aplicarFiltroYOrden(preferirSeleccionado = false) {
        const termino = normalizar(inputUbicacion?.value || '');
        const criterio = selectOrden?.value || 'precio';
        const tarjetas = obtenerTarjetas();

        const coincidencias = tarjetas.filter((t) => {
            if (!termino) return true;
            const nombre = normalizar(t.dataset.nombre || t.querySelector('h2')?.textContent || '');
            return nombre.includes(termino);
        });

        // Si el término no coincide con ningún nombre, mostramos todas para no dejar la lista vacía
        const listaVisible = (termino && coincidencias.length === 0) ? tarjetas : coincidencias;
        const setVisible = new Set(listaVisible);

        tarjetas.forEach((t) => {
            t.style.display = setVisible.has(t) ? '' : 'none';
        });

        const ordenadas = [...tarjetas].sort((a, b) => {
            const cuposA = parseInt(a.dataset.cupos ?? '0', 10) || 0;
            const cuposB = parseInt(b.dataset.cupos ?? '0', 10) || 0;
            const precioA = Number(String(a.dataset.precio || '').replace(/[^\d]/g, '')) || Number.POSITIVE_INFINITY;
            const precioB = Number(String(b.dataset.precio || '').replace(/[^\d]/g, '')) || Number.POSITIVE_INFINITY;

            if (criterio === 'disponibilidad') {
                return cuposB - cuposA;
            }
            return precioA - precioB;
        });

        ordenadas.forEach((t) => listaContenedor.appendChild(t));

        const visibles = listaVisible.length;
        if (cantidadBadge) {
            cantidadBadge.textContent = `${visibles} ${visibles === 1 ? 'opción' : 'opciones'}`;
        }

        let objetivo = null;
        if (preferirSeleccionado && parqueaderoSel) {
            objetivo = ordenadas.find((t) =>
                t.style.display !== 'none' &&
                ((parqueaderoSel.id && String(t.dataset.id) === String(parqueaderoSel.id)) ||
                    (parqueaderoSel.nombre && normalizar(t.dataset.nombre) === normalizar(parqueaderoSel.nombre)))
            );
        }

        if (!objetivo) {
            objetivo = ordenadas.find((t) => t.style.display !== 'none');
        }

        if (objetivo) {
            actualizarPanelDerecho(objetivo);
        }
    }

    listaContenedor.addEventListener('click', (e) => {
        const tarjeta = e.target.closest('.tarjeta-parqueadero');
        if (tarjeta) {
            actualizarPanelDerecho(tarjeta);
        }
    });

    selectOrden?.addEventListener('change', () => aplicarFiltroYOrden(false));

    inputUbicacion?.addEventListener('input', () => {
        clearTimeout(timerEscritura);
        if (!inputUbicacion.value.trim()) {
            aplicarFiltroYOrden(false);
            return;
        }
        timerEscritura = setTimeout(() => aplicarFiltroYOrden(false), 280);
    });

    inputUbicacion?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(timerEscritura);
            aplicarFiltroYOrden(false);
        }
    });

    btnReservar?.addEventListener('click', () => {
        if (!formBuscador) return;
        sincronizarResumen();
        formBuscador.dataset.enviarBackend = '1';
        formBuscador.requestSubmit();
    });

    formBuscador?.addEventListener('submit', (e) => {
        sincronizarResumen();
        if (!formBuscador.dataset.enviarBackend) {
            e.preventDefault();
            clearTimeout(timerEscritura);
            aplicarFiltroYOrden(false);
        }
    });

    aplicarFiltroYOrden(true);
});
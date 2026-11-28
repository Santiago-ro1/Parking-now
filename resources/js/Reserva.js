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
});
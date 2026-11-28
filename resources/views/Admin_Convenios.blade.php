<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convenios - Administrador | Parking-now</title>
    <link rel="shortcut icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/Admin_Convenios.css'])

</head>

<body>

    <div class="dashboard">

        <aside class="barra-lateral">

            <div class="logo">
                <a href="{{ route('Index') }}">
                    <img src="{{ asset('images/Logofsinfondo.png') }}" alt="Logo Parking-now">
                </a>
            </div>

            <nav class="menu">

                <a href="{{ route('Administrador') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('Admin_Parqueadero') }}">
                    <i class="fa-solid fa-car"></i>
                    <span>Parqueadero</span>
                    <i class="fa-solid fa-chevron-right flecha"></i>
                </a>

                <a href="{{ route('Admin_Reservas') }}">
                    <i class="fa-regular fa-calendar"></i>
                    <span>Reservas</span>
                </a>

                <a href="{{ route('Admin_cajero') }}">
                    <i class="fa-solid fa-user"></i>
                    <span>Cajero Conductor</span>
                </a>

                <a href="{{ route('Admin_Horario') }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Horario</span>
                </a>

                <a href="{{ route('Admin_Ingreso_salida') }}">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Ingresos y salidas</span>
                </a>

                <a href="{{ route('Admin_usuarios') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Usuarios</span>
                </a>

                <a href="#">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reportes</span>
                </a>

                <a href="#">
                    <i class="fa-regular fa-messages"></i>
                    <span>PQRS y Reseñas</span>
                </a>

                <a href="{{ route('Admin_Convenios') }}" class="menu-activo">
                    <i class="fa-solid fa-handshake"></i>
                    <span>Convenios</span>
                </a>

                <a href="#">
                    <i class="fa-solid fa-gear"></i>
                    <span>Configuración</span>
                </a>

            </nav>

            <div class="cerrar-sesion">
                <a href="{{ route('Index') }}">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Cerrar sesión</span>
                </a>
            </div>

        </aside>

        <div class="contenido-dashboard">

            <header class="encabezado-dashboard">

                <button type="button" class="boton-menu" id="btn-menu-convenios" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="saludo">
                    <h1>
                        Hola, Administrador
                    </h1>
                    <p>
                        Gestión de convenios empresariales y parqueaderos aliados
                    </p>
                </div>

                <div class="acciones-header">

                    <button type="button" class="notificaciones" aria-label="Notificaciones">
                        <i class="fa-regular fa-bell"></i>
                        <span class="punto-notificacion"></span>
                    </button>

                    <div class="usuario-header">
                        <div class="foto-usuario">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="informacion-usuario">
                            <strong>Administrador</strong>
                            <span>Administrador</span>
                        </div>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>

            </header>

            <main class="modulo-convenios">

                <section class="titulo-dashboard">
                    <div>
                        <h2>Convenios</h2>
                        <p>Gestiona los convenios vigentes, porcentajes de descuento y parqueaderos asociados.</p>
                    </div>
                    <button type="button" class="convenios-btn-primario" id="btn-nuevo-convenio">
                        <i class="fa-solid fa-plus"></i>
                        <span>Nuevo convenio</span>
                    </button>
                </section>

                <section class="tarjetas-resumen">
                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h3>Convenios activos</h3>
                        <strong id="convenios-total-activos">2</strong>
                        <p>Vigentes actualmente</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <h3>Empresas aliadas</h3>
                        <strong>3</strong>
                        <p>Registradas en el sistema</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-solid fa-percent"></i>
                        </div>
                        <h3>Descuento máximo</h3>
                        <strong>20%</strong>
                        <p>En convenios vigentes</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-solid fa-square-parking"></i>
                        </div>
                        <h3>Parqueaderos vinculados</h3>
                        <strong>4</strong>
                        <p>Con relación en convenio</p>
                    </article>
                </section>

                <section class="panel convenios-panel-form" id="panel-form-convenio">
                    <div class="titulo-panel">
                        <div>
                            <h2 id="convenios-titulo-form">Registrar convenio</h2>
                            <p>Completa los datos del convenio y asocia los parqueaderos correspondientes.</p>
                        </div>
                    </div>

                    <form id="form-convenio" class="convenios-grid-form">
                        <input type="hidden" id="id_convenio" name="id_convenio" value="">

                        <div class="convenios-campo">
                            <label for="nombre">Nombre del convenio</label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                placeholder="Ej. Convenio Empresarial Norte"
                                required
                            >
                        </div>

                        <div class="convenios-campo">
                            <label for="id_empresa">Empresa (ID / Nombre)</label>
                            <select id="id_empresa" name="id_empresa" required>
                                <option value="">Selecciona una empresa</option>
                                <option value="1">Empresa #1 - Soluciones Andinas S.A.S.</option>
                                <option value="2">Empresa #2 - Clínica Metropolitana</option>
                                <option value="3">Empresa #3 - Grupo Comercial Suba</option>
                            </select>
                        </div>

                        <div class="convenios-campo">
                            <label for="porcentaje_descuento">Porcentaje de descuento (%)</label>
                            <input
                                type="number"
                                id="porcentaje_descuento"
                                name="porcentaje_descuento"
                                min="1"
                                max="100"
                                step="0.5"
                                placeholder="Ej. 15"
                                required
                            >
                        </div>

                        <div class="convenios-campo">
                            <label for="estado">Estado</label>
                            <select id="estado" name="estado" required>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>

                        <div class="convenios-campo">
                            <label for="fecha_inicio">Fecha de inicio</label>
                            <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                        </div>

                        <div class="convenios-campo">
                            <label for="fecha_fin">Fecha de fin</label>
                            <input type="date" id="fecha_fin" name="fecha_fin" required>
                        </div>

                        <div class="convenios-campo convenios-campo-ancho">
                            <label for="descripcion">Descripción</label>
                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="2"
                                placeholder="Describe las condiciones o alcance del convenio..."
                            ></textarea>
                        </div>

                        <div class="convenios-campo convenios-campo-ancho">
                            <label>Parqueaderos asociados (parqueadero_convenio)</label>
                            <div class="convenios-parqueaderos-lista">
                                <label class="convenios-check-item">
                                    <input type="checkbox" name="parqueaderos[]" value="1">
                                    <span>Parqueadero Don Rafa #1</span>
                                </label>
                                <label class="convenios-check-item">
                                    <input type="checkbox" name="parqueaderos[]" value="2">
                                    <span>Parqueadero Don Rafa 2</span>
                                </label>
                                <label class="convenios-check-item">
                                    <input type="checkbox" name="parqueaderos[]" value="3">
                                    <span>Parqueadero Don Rafa #3</span>
                                </label>
                                <label class="convenios-check-item">
                                    <input type="checkbox" name="parqueaderos[]" value="4">
                                    <span>Parking Empresarial</span>
                                </label>
                            </div>
                        </div>

                        <div class="convenios-acciones-form convenios-campo-ancho">
                            <button type="button" class="convenios-btn-secundario" id="btn-limpiar-convenio">
                                Limpiar
                            </button>
                            <button type="submit" class="convenios-btn-primario">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Guardar convenio</span>
                            </button>
                        </div>
                    </form>
                </section>

                <section class="panel">
                    <div class="titulo-panel convenios-cabecera-tabla">
                        <div>
                            <h2>Convenios registrados</h2>
                            <p>Consulta, filtra o edita los convenios existentes.</p>
                        </div>

                        <div class="convenios-filtros">
                            <input
                                type="search"
                                id="buscar-convenio"
                                class="convenios-input-filtro"
                                placeholder="Buscar convenio o empresa..."
                            >
                            <select id="filtro-estado-convenio" class="convenios-select-filtro">
                                <option value="todos">Todos los estados</option>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="tabla-contenedor">
                        <table id="tabla-convenios">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Empresa</th>
                                    <th>Descuento</th>
                                    <th>Fecha inicio</th>
                                    <th>Fecha fin</th>
                                    <th>Parqueaderos</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="cuerpo-tabla-convenios">
                                <tr
                                    data-id="1"
                                    data-nombre="Convenio Empresarial Norte"
                                    data-descripcion="Aplica para empleados con carné corporativo."
                                    data-descuento="15"
                                    data-fecha-inicio="2026-01-10"
                                    data-fecha-fin="2026-12-31"
                                    data-estado="Activo"
                                    data-empresa="1"
                                    data-parqueaderos="1,4"
                                >
                                    <td>#1</td>
                                    <td>
                                        <strong>Convenio Empresarial Norte</strong>
                                        <span class="convenios-subtexto">Aplica para empleados con carné corporativo.</span>
                                    </td>
                                    <td>Empresa #1</td>
                                    <td><strong>15%</strong></td>
                                    <td>2026-01-10</td>
                                    <td>2026-12-31</td>
                                    <td>Don Rafa #1, Parking Empresarial</td>
                                    <td><span class="estado confirmado">Activo</span></td>
                                    <td>
                                        <button type="button" class="btn-editar-convenio" title="Editar">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn-estado-convenio" title="Cambiar estado">
                                            <i class="fa-solid fa-rotate"></i>
                                        </button>
                                    </td>
                                </tr>

                                <tr
                                    data-id="2"
                                    data-nombre="Convenio Salud y Atención"
                                    data-descripcion="Descuento para personal médico y citas programadas."
                                    data-descuento="20"
                                    data-fecha-inicio="2026-02-15"
                                    data-fecha-fin="2026-11-30"
                                    data-estado="Activo"
                                    data-empresa="2"
                                    data-parqueaderos="2"
                                >
                                    <td>#2</td>
                                    <td>
                                        <strong>Convenio Salud y Atención</strong>
                                        <span class="convenios-subtexto">Descuento para personal médico y citas programadas.</span>
                                    </td>
                                    <td>Empresa #2</td>
                                    <td><strong>20%</strong></td>
                                    <td>2026-02-15</td>
                                    <td>2026-11-30</td>
                                    <td>Don Rafa 2</td>
                                    <td><span class="estado confirmado">Activo</span></td>
                                    <td>
                                        <button type="button" class="btn-editar-convenio" title="Editar">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <button type="button" class="btn-estado-convenio" title="Cambiar estado">
                                            <i class="fa-solid fa-rotate"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

            </main>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('form-convenio');
            const btnNuevo = document.getElementById('btn-nuevo-convenio');
            const btnLimpiar = document.getElementById('btn-limpiar-convenio');
            const tituloForm = document.getElementById('convenios-titulo-form');
            const inputBuscar = document.getElementById('buscar-convenio');
            const filtroEstado = document.getElementById('filtro-estado-convenio');
            const cuerpoTabla = document.getElementById('cuerpo-tabla-convenios');
            const contadorActivos = document.getElementById('convenios-total-activos');

            const nombresParqueaderos = {
                '1': 'Don Rafa #1',
                '2': 'Don Rafa 2',
                '3': 'Don Rafa #3',
                '4': 'Parking Empresarial'
            };

            function actualizarContadorActivos() {
                if (!cuerpoTabla || !contadorActivos) return;
                const filas = cuerpoTabla.querySelectorAll('tr');
                let activos = 0;
                filas.forEach((fila) => {
                    if (fila.dataset.estado === 'Activo') {
                        activos++;
                    }
                });
                contadorActivos.textContent = activos;
            }

            function filtrarTabla() {
                const texto = (inputBuscar?.value || '').trim().toLowerCase();
                const estadoSeleccionado = filtroEstado?.value || 'todos';
                const filas = cuerpoTabla?.querySelectorAll('tr') || [];

                filas.forEach((fila) => {
                    const contenido = fila.textContent.toLowerCase();
                    const estadoFila = fila.dataset.estado || '';
                    const coincideTexto = contenido.includes(texto);
                    const coincideEstado = estadoSeleccionado === 'todos' || estadoFila === estadoSeleccionado;
                    fila.style.display = (coincideTexto && coincideEstado) ? '' : 'none';
                });
            }

            function limpiarFormulario() {
                form?.reset();
                document.getElementById('id_convenio').value = '';
                if (tituloForm) tituloForm.textContent = 'Registrar convenio';
            }

            function cargarFilaEnFormulario(fila) {
                document.getElementById('id_convenio').value = fila.dataset.id || '';
                document.getElementById('nombre').value = fila.dataset.nombre || '';
                document.getElementById('descripcion').value = fila.dataset.descripcion || '';
                document.getElementById('porcentaje_descuento').value = fila.dataset.descuento || '';
                document.getElementById('fecha_inicio').value = fila.dataset.fechaInicio || '';
                document.getElementById('fecha_fin').value = fila.dataset.fechaFin || '';
                document.getElementById('estado').value = fila.dataset.estado || 'Activo';
                document.getElementById('id_empresa').value = fila.dataset.empresa || '';

                const seleccionados = (fila.dataset.parqueaderos || '').split(',').filter(Boolean);
                document.querySelectorAll('input[name="parqueaderos[]"]').forEach((chk) => {
                    chk.checked = seleccionados.includes(chk.value);
                });

                if (tituloForm) {
                    tituloForm.textContent = `Editar convenio #${fila.dataset.id}`;
                }
                form?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            cuerpoTabla?.addEventListener('click', (e) => {
                const btnEditar = e.target.closest('.btn-editar-convenio');
                const btnEstado = e.target.closest('.btn-estado-convenio');
                const fila = e.target.closest('tr');
                if (!fila) return;

                if (btnEditar) {
                    cargarFilaEnFormulario(fila);
                }

                if (btnEstado) {
                    const actual = fila.dataset.estado === 'Activo' ? 'Inactivo' : 'Activo';
                    fila.dataset.estado = actual;
                    const badge = fila.querySelector('td:nth-child(8) .estado');
                    if (badge) {
                        badge.textContent = actual;
                        badge.className = `estado ${actual === 'Activo' ? 'confirmado' : 'pendiente'}`;
                    }
                    actualizarContadorActivos();
                    filtrarTabla();
                }
            });

            form?.addEventListener('submit', (e) => {
                e.preventDefault();

                const idExistente = document.getElementById('id_convenio').value;
                const nombre = document.getElementById('nombre').value.trim();
                const descripcion = document.getElementById('descripcion').value.trim();
                const descuento = document.getElementById('porcentaje_descuento').value.trim();
                const fechaInicio = document.getElementById('fecha_inicio').value;
                const fechaFin = document.getElementById('fecha_fin').value;
                const estado = document.getElementById('estado').value;
                const idEmpresa = document.getElementById('id_empresa').value;

                const checks = Array.from(document.querySelectorAll('input[name="parqueaderos[]"]:checked'));
                const idsParqueaderos = checks.map((c) => c.value);
                const textoParqueaderos = idsParqueaderos.length
                    ? idsParqueaderos.map((id) => nombresParqueaderos[id] || `#${id}`).join(', ')
                    : 'Sin asignar';

                if (!nombre || !idEmpresa) return;

                if (idExistente) {
                    const fila = cuerpoTabla.querySelector(`tr[data-id="${idExistente}"]`);
                    if (fila) {
                        fila.dataset.nombre = nombre;
                        fila.dataset.descripcion = descripcion;
                        fila.dataset.descuento = descuento;
                        fila.dataset.fechaInicio = fechaInicio;
                        fila.dataset.fechaFin = fechaFin;
                        fila.dataset.estado = estado;
                        fila.dataset.empresa = idEmpresa;
                        fila.dataset.parqueaderos = idsParqueaderos.join(',');

                        fila.innerHTML = `
                            <td>#${idExistente}</td>
                            <td>
                                <strong>${nombre}</strong>
                                <span class="convenios-subtexto">${descripcion || 'Convenio registrado'}</span>
                            </td>
                            <td>Empresa #${idEmpresa}</td>
                            <td><strong>${descuento}%</strong></td>
                            <td>${fechaInicio}</td>
                            <td>${fechaFin}</td>
                            <td>${textoParqueaderos}</td>
                            <td><span class="estado ${estado === 'Activo' ? 'confirmado' : 'pendiente'}">${estado}</span></td>
                            <td>
                                <button type="button" class="btn-editar-convenio" title="Editar">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="btn-estado-convenio" title="Cambiar estado">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>
                            </td>
                        `;
                    }
                } else {
                    const nuevoId = cuerpoTabla.querySelectorAll('tr').length + 1;
                    const nuevaFila = document.createElement('tr');
                    nuevaFila.dataset.id = String(nuevoId);
                    nuevaFila.dataset.nombre = nombre;
                    nuevaFila.dataset.descripcion = descripcion;
                    nuevaFila.dataset.descuento = descuento;
                    nuevaFila.dataset.fechaInicio = fechaInicio;
                    nuevaFila.dataset.fechaFin = fechaFin;
                    nuevaFila.dataset.estado = estado;
                    nuevaFila.dataset.empresa = idEmpresa;
                    nuevaFila.dataset.parqueaderos = idsParqueaderos.join(',');

                    nuevaFila.innerHTML = `
                        <td>#${nuevoId}</td>
                        <td>
                            <strong>${nombre}</strong>
                            <span class="convenios-subtexto">${descripcion || 'Convenio registrado'}</span>
                        </td>
                        <td>Empresa #${idEmpresa}</td>
                        <td><strong>${descuento}%</strong></td>
                        <td>${fechaInicio}</td>
                        <td>${fechaFin}</td>
                        <td>${textoParqueaderos}</td>
                        <td><span class="estado ${estado === 'Activo' ? 'confirmado' : 'pendiente'}">${estado}</span></td>
                        <td>
                            <button type="button" class="btn-editar-convenio" title="Editar">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn-estado-convenio" title="Cambiar estado">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                        </td>
                    `;

                    cuerpoTabla.prepend(nuevaFila);
                }

                actualizarContadorActivos();
                filtrarTabla();
                limpiarFormulario();
            });

            btnNuevo?.addEventListener('click', () => {
                limpiarFormulario();
                document.getElementById('nombre')?.focus();
            });

            btnLimpiar?.addEventListener('click', limpiarFormulario);
            inputBuscar?.addEventListener('input', filtrarTabla);
            filtroEstado?.addEventListener('change', filtrarTabla);

            actualizarContadorActivos();
        });
    </script>

</body>

</html>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PQRS y Reseñas - Administrador | Parking-now</title>
    <link rel="shortcut icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/Admin_PQRS.css'])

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

                <a href="{{ route('Admin_PQRS') }}" class="menu-activo">
                    <i class="fa-regular fa-messages"></i>
                    <span>PQRS</span>
                </a>

                <a href="#">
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

                <button type="button" class="boton-menu" id="btn-menu-pqrs" aria-label="Abrir menú">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="saludo">
                    <h1>
                        Hola, Administrador
                    </h1>
                    <p>
                        Gestión de peticiones, quejas, reclamos, sugerencias y reseñas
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

            <main class="modulo-pqrs-resenas">

                <section class="titulo-dashboard">
                    <div>
                        <h2>PQRS y Reseñas</h2>
                        <p>Atiende las solicitudes de los usuarios y revisa las calificaciones y comentarios del servicio.</p>
                    </div>

                    <div class="pqrs-resenas-tabs" role="tablist" aria-label="Secciones de PQRS y Reseñas">
                        <button type="button" class="pqrs-tab-btn activo" data-vista="pqrs">
                            <i class="fa-regular fa-comments"></i>
                            <span>PQRS</span>
                        </button>
                        <button type="button" class="pqrs-tab-btn" data-vista="resenas">
                            <i class="fa-regular fa-star"></i>
                            <span>Reseñas</span>
                        </button>
                    </div>
                </section>

                <!-- Tarjetas resumen del módulo -->
                <section class="tarjetas-resumen">
                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-regular fa-envelope-open"></i>
                        </div>
                        <h3>PQRS pendientes</h3>
                        <strong id="pqrs-total-pendientes">2</strong>
                        <p>Por responder o cerrar</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-regular fa-circle-check"></i>
                        </div>
                        <h3>PQRS resueltas</h3>
                        <strong id="pqrs-total-resueltas">1</strong>
                        <p>Atendidas en el sistema</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <h3>Calificación promedio</h3>
                        <strong id="resenas-promedio">4.7 / 5.0</strong>
                        <p>Basado en reseñas de usuarios</p>
                    </article>

                    <article class="tarjeta-resumen">
                        <div class="icono-resumen">
                            <i class="fa-regular fa-comment-dots"></i>
                        </div>
                        <h3>Reseñas publicadas</h3>
                        <strong id="resenas-total">3</strong>
                        <p>Comentarios de parqueaderos</p>
                    </article>
                </section>

                <!-- Bloque 1: PQRS -->
                <div id="bloque-pqrs" class="pqrs-seccion-bloque">
                    <section class="panel pqrs-panel-respuesta">
                        <div class="titulo-panel">
                            <div>
                                <h2 id="titulo-respuesta-pqrs">Responder o actualizar PQRS</h2>
                                <p>Selecciona una solicitud de la tabla para redactar la respuesta y actualizar su estado.</p>
                            </div>
                        </div>

                        <form id="form-respuesta-pqrs" class="pqrs-grid-form">
                            <input type="hidden" id="pqrs-id-seleccionado" value="">

                            <div class="pqrs-campo">
                                <label for="pqrs-radicado">Radicado / Usuario</label>
                                <input
                                    type="text"
                                    id="pqrs-radicado"
                                    placeholder="Selecciona una fila de PQRS"
                                    readonly
                                >
                            </div>

                            <div class="pqrs-campo">
                                <label for="pqrs-estado-select">Estado de la solicitud</label>
                                <select id="pqrs-estado-select">
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="En proceso">En proceso</option>
                                    <option value="Resuelta">Resuelta</option>
                                </select>
                            </div>

                            <div class="pqrs-campo pqrs-campo-ancho">
                                <label for="pqrs-mensaje-original">Mensaje del usuario</label>
                                <textarea
                                    id="pqrs-mensaje-original"
                                    rows="2"
                                    placeholder="Aquí se mostrará el detalle enviado por el usuario..."
                                    readonly
                                ></textarea>
                            </div>

                            <div class="pqrs-campo pqrs-campo-ancho">
                                <label for="pqrs-respuesta-texto">Respuesta del administrador</label>
                                <textarea
                                    id="pqrs-respuesta-texto"
                                    rows="3"
                                    placeholder="Escribe aquí la respuesta o solución para el usuario..."
                                    required
                                ></textarea>
                            </div>

                            <div class="pqrs-acciones-form pqrs-campo-ancho">
                                <button type="button" class="pqrs-btn-secundario" id="btn-limpiar-pqrs">
                                    Limpiar
                                </button>
                                <button type="submit" class="pqrs-btn-primario">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Guardar respuesta</span>
                                </button>
                            </div>
                        </form>
                    </section>

                    <section class="panel">
                        <div class="titulo-panel pqrs-cabecera-tabla">
                            <div>
                                <h2>Listado de PQRS</h2>
                                <p>Filtra por tipo, estado o búsqueda y gestiona cada solicitud.</p>
                            </div>

                            <div class="pqrs-filtros">
                                <input
                                    type="search"
                                    id="buscar-pqrs"
                                    class="pqrs-input-filtro"
                                    placeholder="Buscar por usuario, asunto o ID..."
                                >
                                <select id="filtro-tipo-pqrs" class="pqrs-select-filtro">
                                    <option value="todos">Todos los tipos</option>
                                    <option value="Petición">Petición</option>
                                    <option value="Queja">Queja</option>
                                    <option value="Reclamo">Reclamo</option>
                                    <option value="Sugerencia">Sugerencia</option>
                                </select>
                                <select id="filtro-estado-pqrs" class="pqrs-select-filtro">
                                    <option value="todos">Todos los estados</option>
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="En proceso">En proceso</option>
                                    <option value="Resuelta">Resuelta</option>
                                </select>
                            </div>
                        </div>

                        <div class="tabla-contenedor">
                            <table id="tabla-pqrs">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Tipo</th>
                                        <th>Asunto</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="cuerpo-tabla-pqrs">
                                    <tr
                                        data-id="101"
                                        data-usuario="Santiago R."
                                        data-tipo="Reclamo"
                                        data-asunto="Cobro adicional en reserva"
                                        data-mensaje="Se realizó un cobro extra en la salida del parqueadero Don Rafa #1."
                                        data-respuesta=""
                                        data-estado="Pendiente"
                                    >
                                        <td>#101</td>
                                        <td>Santiago R.</td>
                                        <td><span class="pqrs-etiqueta-tipo">Reclamo</span></td>
                                        <td>
                                            <strong>Cobro adicional en reserva</strong>
                                            <span class="pqrs-subtexto">Se realizó un cobro extra en la salida...</span>
                                        </td>
                                        <td>2026-11-24</td>
                                        <td><span class="estado pendiente">Pendiente</span></td>
                                        <td>
                                            <button type="button" class="btn-responder-pqrs" title="Responder PQRS">
                                                <i class="fa-regular fa-comment-dots"></i>
                                            </button>
                                            <button type="button" class="btn-resolver-pqrs" title="Marcar resuelta">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-id="102"
                                        data-usuario="Valentina G."
                                        data-tipo="Sugerencia"
                                        data-asunto="Señalización de bahías para moto"
                                        data-mensaje="Sería útil mejorar la pintura de las zonas asignadas a motocicletas."
                                        data-respuesta=""
                                        data-estado="Pendiente"
                                    >
                                        <td>#102</td>
                                        <td>Valentina G.</td>
                                        <td><span class="pqrs-etiqueta-tipo">Sugerencia</span></td>
                                        <td>
                                            <strong>Señalización de bahías para moto</strong>
                                            <span class="pqrs-subtexto">Sería útil mejorar la pintura de las zonas...</span>
                                        </td>
                                        <td>2026-11-25</td>
                                        <td><span class="estado pendiente">Pendiente</span></td>
                                        <td>
                                            <button type="button" class="btn-responder-pqrs" title="Responder PQRS">
                                                <i class="fa-regular fa-comment-dots"></i>
                                            </button>
                                            <button type="button" class="btn-resolver-pqrs" title="Marcar resuelta">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-id="103"
                                        data-usuario="Juan P."
                                        data-tipo="Petición"
                                        data-asunto="Certificado de uso mensual"
                                        data-mensaje="Solicito soporte de estacionamiento del mes anterior para reembolso."
                                        data-respuesta="Se envió el soporte correspondiente al correo registrado."
                                        data-estado="Resuelta"
                                    >
                                        <td>#103</td>
                                        <td>Juan P.</td>
                                        <td><span class="pqrs-etiqueta-tipo">Petición</span></td>
                                        <td>
                                            <strong>Certificado de uso mensual</strong>
                                            <span class="pqrs-subtexto">Solicito soporte de estacionamiento del mes...</span>
                                        </td>
                                        <td>2026-11-20</td>
                                        <td><span class="estado confirmado">Resuelta</span></td>
                                        <td>
                                            <button type="button" class="btn-responder-pqrs" title="Ver o editar respuesta">
                                                <i class="fa-regular fa-comment-dots"></i>
                                            </button>
                                            <button type="button" class="btn-resolver-pqrs" title="Marcar resuelta">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                <!-- Bloque 2: Reseñas -->
                <div id="bloque-resenas" class="pqrs-seccion-bloque" hidden>
                    <section class="panel">
                        <div class="titulo-panel pqrs-cabecera-tabla">
                            <div>
                                <h2>Reseñas de usuarios</h2>
                                <p>Revisa los comentarios, calificaciones y estado de visibilidad de cada reseña.</p>
                            </div>

                            <div class="pqrs-filtros">
                                <input
                                    type="search"
                                    id="buscar-resena"
                                    class="pqrs-input-filtro"
                                    placeholder="Buscar por usuario, parqueadero o comentario..."
                                >
                                <select id="filtro-calificacion-resena" class="pqrs-select-filtro">
                                    <option value="todos">Todas las estrellas</option>
                                    <option value="5">5 estrellas</option>
                                    <option value="4">4 estrellas</option>
                                    <option value="3">3 estrellas o menos</option>
                                </select>
                            </div>
                        </div>

                        <div class="pqrs-resenas-grid" id="lista-resenas">
                            <article class="pqrs-tarjeta-resena" data-calificacion="5" data-visible="Visible">
                                <div class="pqrs-resena-cabecera">
                                    <div>
                                        <strong>Laura M.</strong>
                                        <span class="pqrs-subtexto">Parqueadero Don Rafa #1 · 2026-11-26</span>
                                    </div>
                                    <div class="pqrs-estrellas" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <p class="pqrs-resena-texto">
                                    Ingreso rápido, espacio amplio y personal muy atento en la salida.
                                </p>
                                <div class="pqrs-resena-pie">
                                    <span class="estado confirmado">Visible</span>
                                    <button type="button" class="pqrs-btn-secundario btn-visibilidad-resena">
                                        Ocultar reseña
                                    </button>
                                </div>
                            </article>

                            <article class="pqrs-tarjeta-resena" data-calificacion="5" data-visible="Visible">
                                <div class="pqrs-resena-cabecera">
                                    <div>
                                        <strong>Andrés F.</strong>
                                        <span class="pqrs-subtexto">Parking Empresarial · 2026-11-25</span>
                                    </div>
                                    <div class="pqrs-estrellas" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <p class="pqrs-resena-texto">
                                    Muy buena iluminación y la reserva previa me ahorró tiempo en hora pico.
                                </p>
                                <div class="pqrs-resena-pie">
                                    <span class="estado confirmado">Visible</span>
                                    <button type="button" class="pqrs-btn-secundario btn-visibilidad-resena">
                                        Ocultar reseña
                                    </button>
                                </div>
                            </article>

                            <article class="pqrs-tarjeta-resena" data-calificacion="4" data-visible="Visible">
                                <div class="pqrs-resena-cabecera">
                                    <div>
                                        <strong>Carlos T.</strong>
                                        <span class="pqrs-subtexto">Parqueadero Don Rafa 2 · 2026-11-23</span>
                                    </div>
                                    <div class="pqrs-estrellas" aria-label="4 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-regular fa-star"></i>
                                    </div>
                                </div>
                                <p class="pqrs-resena-texto">
                                    Buen precio y ubicación cómoda; solo hubo un poco de fila al pagar.
                                </p>
                                <div class="pqrs-resena-pie">
                                    <span class="estado confirmado">Visible</span>
                                    <button type="button" class="pqrs-btn-secundario btn-visibilidad-resena">
                                        Ocultar reseña
                                    </button>
                                </div>
                            </article>
                        </div>
                    </section>
                </div>

            </main>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabBtns = document.querySelectorAll('.pqrs-tab-btn');
            const bloquePqrs = document.getElementById('bloque-pqrs');
            const bloqueResenas = document.getElementById('bloque-resenas');

            const formRespuesta = document.getElementById('form-respuesta-pqrs');
            const btnLimpiarPqrs = document.getElementById('btn-limpiar-pqrs');
            const inputIdPqrs = document.getElementById('pqrs-id-seleccionado');
            const inputRadicado = document.getElementById('pqrs-radicado');
            const selectEstadoPqrs = document.getElementById('pqrs-estado-select');
            const textareaMensaje = document.getElementById('pqrs-mensaje-original');
            const textareaRespuesta = document.getElementById('pqrs-respuesta-texto');

            const cuerpoPqrs = document.getElementById('cuerpo-tabla-pqrs');
            const buscarPqrs = document.getElementById('buscar-pqrs');
            const filtroTipoPqrs = document.getElementById('filtro-tipo-pqrs');
            const filtroEstadoPqrs = document.getElementById('filtro-estado-pqrs');

            const totalPendientesEl = document.getElementById('pqrs-total-pendientes');
            const totalResueltasEl = document.getElementById('pqrs-total-resueltas');

            const listaResenas = document.getElementById('lista-resenas');
            const buscarResena = document.getElementById('buscar-resena');
            const filtroCalificacion = document.getElementById('filtro-calificacion-resena');
            const promedioEl = document.getElementById('resenas-promedio');
            const totalResenasEl = document.getElementById('resenas-total');

            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach((b) => b.classList.remove('activo'));
                    btn.classList.add('activo');

                    const vista = btn.dataset.vista;
                    if (bloquePqrs) bloquePqrs.hidden = vista !== 'pqrs';
                    if (bloqueResenas) bloqueResenas.hidden = vista !== 'resenas';
                });
            });

            function actualizarContadoresPqrs() {
                const filas = cuerpoPqrs?.querySelectorAll('tr') || [];
                let pendientes = 0;
                let resueltas = 0;

                filas.forEach((fila) => {
                    const estado = fila.dataset.estado;
                    if (estado === 'Resuelta') {
                        resueltas++;
                    } else {
                        pendientes++;
                    }
                });

                if (totalPendientesEl) totalPendientesEl.textContent = pendientes;
                if (totalResueltasEl) totalResueltasEl.textContent = resueltas;
            }

            function aplicarEstadoFilaPqrs(fila, nuevoEstado) {
                fila.dataset.estado = nuevoEstado;
                const badge = fila.querySelector('td:nth-child(6) .estado');
                if (badge) {
                    badge.textContent = nuevoEstado;
                    badge.className = `estado ${nuevoEstado === 'Resuelta' ? 'confirmado' : 'pendiente'}`;
                }
                actualizarContadoresPqrs();
                filtrarPqrs();
            }

            function filtrarPqrs() {
                const texto = (buscarPqrs?.value || '').trim().toLowerCase();
                const tipo = filtroTipoPqrs?.value || 'todos';
                const estado = filtroEstadoPqrs?.value || 'todos';
                const filas = cuerpoPqrs?.querySelectorAll('tr') || [];

                filas.forEach((fila) => {
                    const coincideTexto = fila.textContent.toLowerCase().includes(texto);
                    const coincideTipo = tipo === 'todos' || fila.dataset.tipo === tipo;
                    const coincideEstado = estado === 'todos' || fila.dataset.estado === estado;
                    fila.style.display = (coincideTexto && coincideTipo && coincideEstado) ? '' : 'none';
                });
            }

            cuerpoPqrs?.addEventListener('click', (e) => {
                const btnResponder = e.target.closest('.btn-responder-pqrs');
                const btnResolver = e.target.closest('.btn-resolver-pqrs');
                const fila = e.target.closest('tr');
                if (!fila) return;

                if (btnResponder) {
                    inputIdPqrs.value = fila.dataset.id || '';
                    inputRadicado.value = `#${fila.dataset.id} - ${fila.dataset.usuario} (${fila.dataset.tipo})`;
                    textareaMensaje.value = fila.dataset.mensaje || '';
                    textareaRespuesta.value = fila.dataset.respuesta || '';
                    selectEstadoPqrs.value = fila.dataset.estado || 'Pendiente';
                    formRespuesta?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    textareaRespuesta.focus();
                }

                if (btnResolver) {
                    aplicarEstadoFilaPqrs(fila, 'Resuelta');
                }
            });

            formRespuesta?.addEventListener('submit', (e) => {
                e.preventDefault();
                const id = inputIdPqrs.value;
                if (!id) return;

                const fila = cuerpoPqrs?.querySelector(`tr[data-id="${id}"]`);
                if (fila) {
                    fila.dataset.respuesta = textareaRespuesta.value.trim();
                    aplicarEstadoFilaPqrs(fila, selectEstadoPqrs.value);
                }

                formRespuesta.reset();
                inputIdPqrs.value = '';
            });

            btnLimpiarPqrs?.addEventListener('click', () => {
                formRespuesta?.reset();
                inputIdPqrs.value = '';
            });

            buscarPqrs?.addEventListener('input', filtrarPqrs);
            filtroTipoPqrs?.addEventListener('change', filtrarPqrs);
            filtroEstadoPqrs?.addEventListener('change', filtrarPqrs);

            function actualizarEstadisticasResenas() {
                const tarjetas = listaResenas?.querySelectorAll('.pqrs-tarjeta-resena') || [];
                if (totalResenasEl) totalResenasEl.textContent = tarjetas.length;

                if (!tarjetas.length) {
                    if (promedioEl) promedioEl.textContent = '0.0 / 5.0';
                    return;
                }

                let suma = 0;
                tarjetas.forEach((t) => {
                    suma += Number(t.dataset.calificacion || 0);
                });
                const promedio = (suma / tarjetas.length).toFixed(1);
                if (promedioEl) promedioEl.textContent = `${promedio} / 5.0`;
            }

            function filtrarResenas() {
                const texto = (buscarResena?.value || '').trim().toLowerCase();
                const calif = filtroCalificacion?.value || 'todos';
                const tarjetas = listaResenas?.querySelectorAll('.pqrs-tarjeta-resena') || [];

                tarjetas.forEach((tarjeta) => {
                    const coincideTexto = tarjeta.textContent.toLowerCase().includes(texto);
                    const valor = Number(tarjeta.dataset.calificacion || 0);
                    let coincideCalif = true;

                    if (calif === '5') coincideCalif = valor === 5;
                    if (calif === '4') coincideCalif = valor === 4;
                    if (calif === '3') coincideCalif = valor <= 3;

                    tarjeta.style.display = (coincideTexto && coincideCalif) ? '' : 'none';
                });
            }

            listaResenas?.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-visibilidad-resena');
                const tarjeta = e.target.closest('.pqrs-tarjeta-resena');
                if (!btn || !tarjeta) return;

                const esVisible = tarjeta.dataset.visible !== 'Oculta';
                const nuevoEstado = esVisible ? 'Oculta' : 'Visible';
                tarjeta.dataset.visible = nuevoEstado;

                const badge = tarjeta.querySelector('.pqrs-resena-pie .estado');
                if (badge) {
                    badge.textContent = nuevoEstado;
                    badge.className = `estado ${esVisible ? 'pendiente' : 'confirmado'}`;
                }
                btn.textContent = esVisible ? 'Mostrar reseña' : 'Ocultar reseña';
            });

            buscarResena?.addEventListener('input', filtrarResenas);
            filtroCalificacion?.addEventListener('change', filtrarResenas);

            actualizarContadoresPqrs();
            actualizarEstadisticasResenas();
        });
    </script>

</body>

</html>
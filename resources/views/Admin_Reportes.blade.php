<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Parking-now</title>
    <link rel="shortcut icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/Administrador.css', 'resources/css/Admin_Reportes.css','resources/js/Admin_Reportes.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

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

                <a href="{{ route('Admin_Reportes') }}" class="menu-activo">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reportes</span>
                </a>

                <a href="{{ route('Admin_PQRS') }}">
                    <i class="fa-regular fa-messages"></i>
                    <span>PQRS y Reseñas</span>
                </a>

                <a href="{{ route('Admin_Convenios') }}">
                    <i class="fa-solid fa-handshake"></i>
                    <span>Convenios</span>
                </a>

                <a href="{{ route('Admin_Config') }}">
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

                <button type="button" class="boton-menu" id="btnMenuAdmin" aria-label="Menú lateral">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <div class="saludo">

                    <h1>
                        Reportes y Estadísticas
                    </h1>

                    <p>
                        Consulta ingresos, reservas, ocupación, convenios y PQRS
                    </p>

                </div>

                <div class="acciones-header">

                    <button type="button" class="notificaciones">

                        <i class="fa-regular fa-bell"></i>

                        <span class="punto-notificacion"></span>

                    </button>

                    <div class="usuario-header">

                        <div class="foto-usuario">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div class="informacion-usuario">

                            <strong>
                                Administrador
                            </strong>

                            <span>
                                Administrador
                            </span>

                        </div>

                        <i class="fa-solid fa-chevron-down"></i>

                    </div>

                </div>

            </header>

            <main class="modulo-reportes" id="moduloReportes">

                <section class="titulo-dashboard reportes-encabezado">

                    <div>

                        <h2>
                            Centro de reportes
                        </h2>

                        <p>
                            Filtra por categoría o rango de fechas, analiza gráficas y descarga en CSV.
                        </p>

                    </div>

                    <div class="reportes-acciones">

                        <button type="button" id="btnExportarCsv" class="btn-secundario">
                            <i class="fa-solid fa-file-csv"></i>
                            <span>Exportar CSV</span>
                        </button>

                        <button type="button" id="btnImprimir" class="btn-primario">
                            <i class="fa-solid fa-print"></i>
                            <span>Imprimir</span>
                        </button>

                    </div>

                </section>

                <nav class="reportes-tabs" aria-label="Categorías de reporte">
                    <button type="button" class="tab-btn activa" data-tab="todos">Todos</button>
                    <button type="button" class="tab-btn" data-tab="ingresos">Ingresos</button>
                    <button type="button" class="tab-btn" data-tab="reservas">Reservas</button>
                    <button type="button" class="tab-btn" data-tab="convenios">Convenios</button>
                    <button type="button" class="tab-btn" data-tab="pqrs">PQRS y Reseñas</button>
                </nav>

                <section class="filtros-card" aria-label="Filtros de reporte">
                    <form id="formFiltrosReportes" class="filtros-grid">
                        <div class="campo-grupo">
                            <label for="buscarTexto">Buscar código, sede o detalle</label>
                            <input type="search" id="buscarTexto" placeholder="Ej. #RPT-1046, convenio, reserva...">
                        </div>

                        <div class="campo-grupo">
                            <label for="filtroEstado">Estado</label>
                            <select id="filtroEstado">
                                <option value="todos">Todos los estados</option>
                                <option value="Completado">Completado</option>
                                <option value="Confirmado">Confirmado</option>
                                <option value="En revisión">En revisión</option>
                                <option value="Resuelto">Resuelto</option>
                                <option value="Pendiente">Pendiente</option>
                            </select>
                        </div>

                        <div class="campo-grupo">
                            <label for="fechaDesde">Desde</label>
                            <input type="date" id="fechaDesde" value="2026-11-01">
                        </div>

                        <div class="campo-grupo">
                            <label for="fechaHasta">Hasta</label>
                            <input type="date" id="fechaHasta" value="2026-11-28">
                        </div>

                        <div class="filtros-botones">
                            <button type="submit" class="btn-primario">Filtrar</button>
                            <button type="button" id="btnLimpiarFiltros" class="btn-ghost">Limpiar</button>
                        </div>
                    </form>
                </section>

                <section class="kpis-grid" aria-label="Indicadores principales">
                    <article class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">Total ingresos filtrados</span>
                            <span class="kpi-pill positivo">+12.4%</span>
                        </div>
                        <strong class="kpi-valor" id="kpiMontoTotal">$5.490.000</strong>
                        <span class="kpi-meta">Acumulado según filtros activos</span>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">Registros en reporte</span>
                            <span class="kpi-pill neutro">Activos</span>
                        </div>
                        <strong class="kpi-valor" id="kpiTotalRegistros">6</strong>
                        <span class="kpi-meta">Movimientos encontrados</span>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">Ocupación promedio</span>
                            <span class="kpi-pill positivo">78%</span>
                        </div>
                        <strong class="kpi-valor">78.5%</strong>
                        <span class="kpi-meta">Horas pico: 8:00 a. m. – 11:00 a. m.</span>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">Satisfacción usuarios</span>
                            <span class="kpi-pill positivo">4.7 / 5</span>
                        </div>
                        <strong class="kpi-valor">4.7 ★</strong>
                        <span class="kpi-meta">Basado en reseñas y cierre de PQRS</span>
                    </article>
                </section>

                <section class="graficos-grid" aria-label="Gráficos estadísticos">
                    <article class="grafico-card">
                        <div class="card-cabecera">
                            <div>
                                <h2>Ingresos por fecha</h2>
                                <p>Comparativa visual del periodo seleccionado</p>
                            </div>
                            <span class="etiqueta etiqueta-azul">Serie temporal</span>
                        </div>
                        <div class="canvas-contenedor">
                            <canvas id="graficoIngresos"></canvas>
                        </div>
                    </article>

                    <article class="grafico-card">
                        <div class="card-cabecera">
                            <div>
                                <h2>Distribución por categoría</h2>
                                <p>Participación de cada módulo en el reporte</p>
                            </div>
                            <span class="etiqueta etiqueta-azul">Módulos</span>
                        </div>
                        <div class="canvas-contenedor">
                            <canvas id="graficoCategorias"></canvas>
                        </div>
                    </article>
                </section>

                <section class="tabla-card" aria-label="Tabla de registros del reporte">
                    <div class="card-cabecera">
                        <div>
                            <h2>Detalle de registros</h2>
                            <p id="contadorRegistros">Mostrando 6 de 6 registros</p>
                        </div>
                        <div class="orden-grupo">
                            <label for="ordenarPor">Ordenar:</label>
                            <select id="ordenarPor">
                                <option value="fecha-desc">Fecha (más reciente)</option>
                                <option value="fecha-asc">Fecha (más antigua)</option>
                                <option value="monto-desc">Monto (mayor a menor)</option>
                                <option value="monto-asc">Monto (menor a mayor)</option>
                            </select>
                        </div>
                    </div>

                    <div class="tabla-responsive">
                        <table class="tabla-reportes" id="tablaReportes">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Fecha</th>
                                    <th>Categoría</th>
                                    <th>Sede / Referencia</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                    <th class="col-derecha">Monto</th>
                                    <th class="col-centro">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="cuerpoTablaReportes">
                                <tr data-codigo="#RPT-1046" data-fecha="2026-11-28" data-categoria="ingresos" data-sede="Sede Principal" data-estado="Completado" data-monto="1420000" data-detalle="Recaudo diario en caja principal y pagos digitales verificados.">
                                    <td class="codigo">#RPT-1046</td>
                                    <td>2026-11-28</td>
                                    <td><span class="etiqueta etiqueta-azul">Ingresos</span></td>
                                    <td>Sede Principal</td>
                                    <td>Recaudo diario turno mañana</td>
                                    <td><span class="estado estado-ok">Completado</span></td>
                                    <td class="col-derecha monto">$1.420.000</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                                <tr data-codigo="#RPT-1045" data-fecha="2026-11-26" data-categoria="reservas" data-sede="Sede Norte" data-estado="Confirmado" data-monto="900000" data-detalle="Lote de 45 reservas confirmadas mediante el portal web de Parking Now.">
                                    <td class="codigo">#RPT-1045</td>
                                    <td>2026-11-26</td>
                                    <td><span class="etiqueta etiqueta-azul">Reservas</span></td>
                                    <td>Sede Norte</td>
                                    <td>45 reservas confirmadas en plataforma</td>
                                    <td><span class="estado estado-ok">Confirmado</span></td>
                                    <td class="col-derecha monto">$900.000</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                                <tr data-codigo="#RPT-1044" data-fecha="2026-11-22" data-categoria="convenios" data-sede="Aliado Corporativo" data-estado="En revisión" data-monto="1850000" data-detalle="Liquidación mensual de horas bonificadas bajo convenio empresarial vigente.">
                                    <td class="codigo">#RPT-1044</td>
                                    <td>2026-11-22</td>
                                    <td><span class="etiqueta etiqueta-azul">Convenios</span></td>
                                    <td>Aliado Corporativo</td>
                                    <td>Liquidación mensual convenio activo</td>
                                    <td><span class="estado estado-proceso">En revisión</span></td>
                                    <td class="col-derecha monto">$1.850.000</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                                <tr data-codigo="#RPT-1043" data-fecha="2026-11-18" data-categoria="pqrs" data-sede="Sede Principal" data-estado="Resuelto" data-monto="680000" data-detalle="Cierre de 12 PQRS y consolidado de reseñas con promedio 4.7/5.">
                                    <td class="codigo">#RPT-1043</td>
                                    <td>2026-11-18</td>
                                    <td><span class="etiqueta etiqueta-azul">PQRS</span></td>
                                    <td>Sede Principal</td>
                                    <td>Cierre PQRS y consolidado reseñas</td>
                                    <td><span class="estado estado-ok">Resuelto</span></td>
                                    <td class="col-derecha monto">$680.000</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                                <tr data-codigo="#RPT-1042" data-fecha="2026-11-14" data-categoria="ingresos" data-sede="Sede Occidente" data-estado="Completado" data-monto="640000" data-detalle="Ingresos por rotación de vehículos y pases por horas.">
                                    <td class="codigo">#RPT-1042</td>
                                    <td>2026-11-14</td>
                                    <td><span class="etiqueta etiqueta-azul">Ingresos</span></td>
                                    <td>Sede Occidente</td>
                                    <td>Recaudo semanal por rotación</td>
                                    <td><span class="estado estado-ok">Completado</span></td>
                                    <td class="col-derecha monto">$640.000</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                                <tr data-codigo="#RPT-1041" data-fecha="2026-11-08" data-categoria="reservas" data-sede="Sede Principal" data-estado="Pendiente" data-monto="0" data-detalle="Reservas programadas pendientes de ingreso efectivo en portería.">
                                    <td class="codigo">#RPT-1041</td>
                                    <td>2026-11-08</td>
                                    <td><span class="etiqueta etiqueta-azul">Reservas</span></td>
                                    <td>Sede Principal</td>
                                    <td>Reservas programadas por ingresar</td>
                                    <td><span class="estado estado-pendiente">Pendiente</span></td>
                                    <td class="col-derecha monto">$0</td>
                                    <td class="col-centro"><button type="button" class="btn-ver-detalle">Ver</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="estadoVacio" class="estado-vacio" hidden>
                        <p>No se encontraron registros con los filtros actuales.</p>
                        <button type="button" id="btnResetVacio" class="btn-secundario">Restablecer filtros</button>
                    </div>
                </section>

                <div class="modal-backdrop" id="modalDetalle" hidden>
                    <div class="modal-caja" role="dialog" aria-modal="true" aria-labelledby="modalTitulo">
                        <div class="modal-header">
                            <h3 id="modalTitulo">Detalle del registro</h3>
                            <button type="button" class="modal-cerrar" id="cerrarModal" aria-label="Cerrar">&times;</button>
                        </div>
                        <div class="modal-body" id="modalContenido"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn-primario" id="btnAceptarModal">Cerrar</button>
                        </div>
                    </div>
                </div>

            </main>

        </div>

    </div>
</body>

</html>
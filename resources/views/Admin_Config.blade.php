<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Parking-now</title>
    <link rel="shortcut icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/Admin_Config.css','resources/js/Admin_Config.js'])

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

                <a href="{{ route('Admin_Reportes') }}">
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

                <a href="{{ route('Admin_Config') }}" class="menu-activo">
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
                        Configuración del sistema
                    </h1>

                    <p>
                        Ajusta parámetros generales, tarifas, reservas y notificaciones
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

            <main class="modulo-configuracion" id="moduloConfiguracion">

                <section class="titulo-dashboard config-encabezado">

                    <div>

                        <h2>
                            Parámetros de Parking-now
                        </h2>

                        <p>
                            Configura la operación del parqueadero y guarda los cambios del panel.
                        </p>

                    </div>

                    <div class="config-acciones">

                        <button type="button" id="btnRestablecerConfig" class="btn-ghost">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Restablecer</span>
                        </button>

                        <button type="submit" form="formConfiguracion" class="btn-primario">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Guardar cambios</span>
                        </button>

                    </div>

                </section>

                <div class="alerta-guardado" id="alertaGuardado" role="status" hidden>
                    <i class="fa-solid fa-circle-check"></i>
                    <span id="mensajeAlerta">Configuración actualizada correctamente.</span>
                </div>

                <nav class="config-tabs" aria-label="Secciones de configuración">
                    <button type="button" class="tab-btn activa" data-seccion="general">General</button>
                    <button type="button" class="tab-btn" data-seccion="tarifas">Tarifas y Reservas</button>
                    <button type="button" class="tab-btn" data-seccion="notificaciones">Notificaciones</button>
                    <button type="button" class="tab-btn" data-seccion="seguridad">Seguridad y Acceso</button>
                </nav>

                <form id="formConfiguracion" class="config-formulario">

                    <!-- Sección General -->
                    <section class="config-card" data-panel="general">
                        <div class="card-cabecera">
                            <h2>Datos generales del parqueadero</h2>
                            <p>Información visible en comprobantes, panel y portal de usuarios.</p>
                        </div>

                        <div class="campos-grid">
                            <div class="campo-grupo">
                                <label for="nombreSistema">Nombre comercial</label>
                                <input type="text" id="nombreSistema" value="Parking-now" required>
                            </div>

                            <div class="campo-grupo">
                                <label for="sedePrincipal">Sede principal</label>
                                <input type="text" id="sedePrincipal" value="Sede Principal — Bogotá">
                            </div>

                            <div class="campo-grupo">
                                <label for="correoContacto">Correo de contacto</label>
                                <input type="email" id="correoContacto" value="contacto@parkingnow.local">
                            </div>

                            <div class="campo-grupo">
                                <label for="telefonoContacto">Teléfono / WhatsApp</label>
                                <input type="text" id="telefonoContacto" value="320 000 0000">
                            </div>

                            <div class="campo-grupo campo-ancho">
                                <label for="direccionSede">Dirección</label>
                                <input type="text" id="direccionSede" value="Cl. 127 # 45-20, Bogotá D. C.">
                            </div>
                        </div>
                    </section>

                    <!-- Sección Tarifas y Reservas -->
                    <section class="config-card" data-panel="tarifas">
                        <div class="card-cabecera">
                            <h2>Tarifas y reglas de reserva</h2>
                            <p>Define cobros base, tolerancia de ingreso y tiempos de espera.</p>
                        </div>

                        <div class="campos-grid">
                            <div class="campo-grupo">
                                <label for="tarifaCarroHora">Tarifa carro por hora (COP)</label>
                                <input type="number" id="tarifaCarroHora" min="0" step="100" value="4500">
                            </div>

                            <div class="campo-grupo">
                                <label for="tarifaMotoHora">Tarifa moto por hora (COP)</label>
                                <input type="number" id="tarifaMotoHora" min="0" step="100" value="2500">
                            </div>

                            <div class="campo-grupo">
                                <label for="minutosTolerancia">Minutos de gracia / tolerancia</label>
                                <input type="number" id="minutosTolerancia" min="0" max="120" value="15">
                            </div>

                            <div class="campo-grupo">
                                <label for="limiteCancelacion">Anticipación mínima cancelación (horas)</label>
                                <input type="number" id="limiteCancelacion" min="0" max="72" value="2">
                            </div>
                        </div>

                        <div class="interruptores-lista">
                            <label class="interruptor-item">
                                <div>
                                    <strong>Permitir reservas anticipadas en línea</strong>
                                    <span>Habilita que los conductores reserven cupos desde el portal web.</span>
                                </div>
                                <input type="checkbox" id="chkReservasOnline" checked>
                            </label>

                            <label class="interruptor-item">
                                <div>
                                    <strong>Aplicar descuentos de convenios automáticamente</strong>
                                    <span>Valida convenios activos al registrar salida o liquidación.</span>
                                </div>
                                <input type="checkbox" id="chkConveniosAuto" checked>
                            </label>
                        </div>
                    </section>

                    <!-- Sección Notificaciones -->
                    <section class="config-card" data-panel="notificaciones">
                        <div class="card-cabecera">
                            <h2>Alertas y notificaciones</h2>
                            <p>Controla avisos operativos para el administrador y cajeros.</p>
                        </div>

                        <div class="interruptores-lista">
                            <label class="interruptor-item">
                                <div>
                                    <strong>Alerta de ocupación alta (mayor a 85%)</strong>
                                    <span>Notifica cuando el parqueadero supere el umbral de cupos ocupados.</span>
                                </div>
                                <input type="checkbox" id="chkAlertaOcupacion" checked>
                            </label>

                            <label class="interruptor-item">
                                <div>
                                    <strong>Aviso de nuevas PQRS o reseñas</strong>
                                    <span>Muestra indicador cuando un usuario registra una solicitud o calificación.</span>
                                </div>
                                <input type="checkbox" id="chkAlertaPqrs" checked>
                            </label>

                            <label class="interruptor-item">
                                <div>
                                    <strong>Resumen diario de caja al cierre</strong>
                                    <span>Prepara el consolidado de ingresos y movimientos por turno.</span>
                                </div>
                                <input type="checkbox" id="chkResumenDiario">
                            </label>
                        </div>
                    </section>

                    <!-- Sección Seguridad y Acceso -->
                    <section class="config-card" data-panel="seguridad">
                        <div class="card-cabecera">
                            <h2>Seguridad y sesión</h2>
                            <p>Parámetros de tiempo de sesión y control de acceso administrativo.</p>
                        </div>

                        <div class="campos-grid">
                            <div class="campo-grupo">
                                <label for="tiempoInactividad">Cierre por inactividad (minutos)</label>
                                <input type="number" id="tiempoInactividad" min="5" max="480" value="60">
                            </div>

                            <div class="campo-grupo">
                                <label for="modoMantenimiento">Estado operativo del portal</label>
                                <select id="modoMantenimiento">
                                    <option value="activo" selected>Operativo (abierto al público)</option>
                                    <option value="mantenimiento">Mantenimiento programado</option>
                                </select>
                            </div>
                        </div>
                    </section>

                </form>

            </main>

        </div>

    </div>

</body>

</html>
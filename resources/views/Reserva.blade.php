<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas | Parking-now</title>
    <link rel="icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/mapa-parqueaderos.css', 'resources/js/Reserva.js'])
</head>
<body>

    <header class="encabezado">
        <a href="{{ route('Index') }}">
            <img src="{{ asset('images/Logofsinfondo.png') }}" width="25%" alt="Logo Parking-now">
        </a>

        <nav class="navegacion">
            <a href="{{ route('Index') }}">Inicio</a>
            <a href="#" class="activo">Mapa</a>
            <a href="#">Mis reservas</a>
            <a href="#">Pagos</a>
        </nav>

        <div class="perfil">
            <button type="button" class="notificaciones" aria-label="Notificaciones">
                <i class="fa-regular fa-bell"></i>
            </button>
            <div class="avatar">
                <i class="fa-solid fa-user"></i>
            </div>
            <span>Mi cuenta</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </header>

    <main class="contenedor">

        @if ($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;margin-bottom:12px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="buscador" action="{{ route('reservas.store') }}" method="POST" data-enviar-backend="1">
            @csrf
            <input type="hidden" name="id_parqueadero" id="input-id-parqueadero" value="{{ $seleccionado['id'] ?? '' }}">
            <div class="campo-busqueda">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="ubicacion"
                    id="ubicacion"
                    value="{{ request('ubicacion', request('zona')) }}"
                    placeholder="Buscar parqueadero, dirección o zona"
                    aria-label="Ubicación del parqueadero"
                >
            </div>

            <div class="campo-filtro">
                <label for="fecha">
                    <i class="fa-regular fa-calendar"></i>
                    Fecha
                </label>
                <input type="date" id="fecha" name="fecha" value="{{ request('fecha', request('Fecha')) }}">
            </div>

            <div class="campo-filtro">
                <label for="hora">
                    <i class="fa-regular fa-clock"></i>
                    Hora de llegada
                </label>
                <input type="time" id="hora" name="hora" value="{{ request('hora', request('hora-entrada')) }}">
            </div>

            <div class="selector-vehiculo-wrapper">
                <button
                    type="button"
                    class="campo-filtro disparador-vehiculo"
                    id="btn-toggle-vehiculo"
                    aria-expanded="false"
                    aria-controls="panel-vehiculo"
                >
                    <span class="vehiculo-encabezado">
                        <i class="fa-solid fa-car" id="icono-vehiculo-barra"></i>
                        <span>Vehículo</span>
                    </span>
                    <span class="vehiculo-resumen-linea">
                        <strong id="resumen-vehiculo-texto">Carro · Chevrolet Onix</strong>
                        <i class="fa-solid fa-chevron-down" id="flecha-vehiculo"></i>
                    </span>
                </button>

                <input type="hidden" id="vehiculo" name="vehiculo" value="{{ request('vehiculo', 'Carro') }}">
                <input type="hidden" id="vehiculo-marca-valor" name="marca" value="{{ request('marca', 'Chevrolet') }}">
                <input type="hidden" id="vehiculo-modelo-valor" name="modelo" value="{{ request('modelo', 'Onix') }}">
                <input type="hidden" id="vehiculo-anio-valor" name="anio" value="{{ request('anio', '2024') }}">
                <input type="hidden" id="vehiculo-placa-valor" name="placa" value="{{ request('placa', 'ABC123') }}">
                <input type="hidden" id="vehiculo-color-valor" name="color" value="{{ request('color', 'Gris') }}">
                <input type="hidden" id="vehiculo-estado-valor" name="estado_vehiculo" value="{{ request('estado_vehiculo') }}">

                <div class="panel-vehiculo" id="panel-vehiculo" hidden>
                    <div class="panel-vehiculo-cabecera">
                        <span>Datos del vehículo</span>
                        <button type="button" class="cerrar-panel-vehiculo" id="cerrar-panel-vehiculo" aria-label="Cerrar panel de vehículo">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- 1. Tipo de vehículo -->
                    <div class="bloque-paso-vehiculo">
                        <label class="titulo-paso-vehiculo">1. Tipo de vehículo</label>
                        <div class="opciones-tipo-vehiculo" role="radiogroup" aria-label="Tipo de vehículo">
                            <button type="button" class="opcion-tipo activo" data-tipo="Carro" data-icono="fa-car">
                                <i class="fa-solid fa-car"></i>
                                <span>Carro</span>
                            </button>
                            <button type="button" class="opcion-tipo" data-tipo="Moto" data-icono="fa-motorcycle">
                                <i class="fa-solid fa-motorcycle"></i>
                                <span>Moto</span>
                            </button>
                        </div>
                    </div>

                    <hr class="divisor-panel-vehiculo">

                    <!-- 2. Marca -->
                    <div class="bloque-paso-vehiculo">
                        <label class="titulo-paso-vehiculo" for="select-marca-panel">2. Marca</label>
                        <div class="tarjeta-marca-panel">
                            <span class="insignia-marca" id="insignia-marca-panel">CH</span>
                            <div class="marca-info-panel">
                                <select id="select-marca-panel" class="select-marca-limpio">
                                    <option value="Chevrolet" selected>Chevrolet</option>
                                    <option value="Mazda">Mazda</option>
                                    <option value="Renault">Renault</option>
                                    <option value="Toyota">Toyota</option>
                                    <option value="Kia">Kia</option>
                                    <option value="Nissan">Nissan</option>
                                    <option value="Hyundai">Hyundai</option>
                                    <option value="Volkswagen">Volkswagen</option>
                                    <option value="Ford">Ford</option>
                                    <option value="Suzuki">Suzuki</option>
                                    <option value="Otra">Otra</option>
                                </select>
                                <small id="subtitulo-marca-panel">Marca seleccionada</small>
                            </div>
                            <i class="fa-solid fa-chevron-down flecha-marca-panel"></i>
                        </div>

                        <div class="mini-campo-vehiculo campo-otra-marca" id="contenedor-otra-marca" hidden>
                            <label for="input-otra-marca">Escribe la marca</label>
                            <input type="text" id="input-otra-marca" placeholder="Ingresa el nombre de la marca">
                        </div>
                    </div>

                    <hr class="divisor-panel-vehiculo">

                    <!-- 3. Modelo, año, placa y color -->
                    <div class="bloque-paso-vehiculo">
                        <label class="titulo-paso-vehiculo">3. Modelo, año, placa y color</label>
                        <div class="grid-datos-vehiculo">
                            <div class="mini-campo-vehiculo">
                                <label for="input-modelo-panel">Modelo</label>
                                <input type="text" id="input-modelo-panel" value="Onix" placeholder="Ej. Onix">
                            </div>
                            <div class="mini-campo-vehiculo">
                                <label for="input-anio-panel">Año</label>
                                <input type="text" id="input-anio-panel" value="2024" placeholder="Ej. 2024">
                            </div>
                            <div class="mini-campo-vehiculo">
                                <label for="input-placa-panel">Placa</label>
                                <input type="text" id="input-placa-panel" value="ABC123" placeholder="Ej. ABC123">
                            </div>
                            <div class="mini-campo-vehiculo">
                                <label for="input-color-panel">Color</label>
                                <input type="text" id="input-color-panel" value="Gris" placeholder="Ej. Gris">
                            </div>
                        </div>
                    </div>

                    <hr class="divisor-panel-vehiculo">

                    <!-- 4. Estado del vehículo -->
                    <div class="bloque-paso-vehiculo">
                        <label class="titulo-paso-vehiculo" for="input-estado-vehiculo">4. Estado del vehículo</label>
                        <textarea
                            id="input-estado-vehiculo"
                            class="textarea-estado-vehiculo"
                            rows="2"
                            placeholder="Describe libremente el estado de tu vehículo (ej. buen estado general, rayón leve en puerta derecha, llantas nuevas...)"
                        ></textarea>
                    </div>

                    <div class="acciones-panel-vehiculo">
                        <button type="button" class="boton-aceptar-vehiculo" id="btn-aceptar-vehiculo">
                            <i class="fa-solid fa-check"></i>
                            Aceptar
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="boton-buscar">
                <i class="fa-solid fa-magnifying-glass"></i>
                Reservar
            </button>
        </form>

        <section class="resultados">

            <aside class="lista-parqueaderos">
                <div class="titulo-lista">
                    <div>
                        <h1>Parqueaderos cercanos</h1>
                        <p>Encuentra el lugar ideal para estacionar</p>
                    </div>
                    <span class="cantidad">5 opciones</span>
                </div>

                <div class="ordenar">
                    <label for="orden">Ordenar por</label>
                    <select id="orden" name="orden">
                        <option value="precio" {{ ($ordenActual ?? 'precio') === 'precio' ? 'selected' : '' }}>Menor precio</option>
                        <option value="disponibilidad" {{ ($ordenActual ?? '') === 'disponibilidad' ? 'selected' : '' }}>Disponibilidad</option>
                    </select>
                </div>

                @foreach ($parqueaderos as $idx => $parq)
                    @php
                        $cupos = (int) ($parq['espacios_disponibles'] ?? 0);
                        $tarifa = $parq['tarifa'] ?? null;
                    @endphp
                    <article
                        class="tarjeta-parqueadero {{ $idx === 0 ? 'seleccionado' : '' }}"
                        data-id="{{ $parq['id'] }}"
                        data-nombre="{{ $parq['nombre'] }}"
                        data-zona="{{ $parq['zona'] }}"
                        data-precio="{{ $tarifa ?? '' }}"
                        data-cupos="{{ $cupos }}"
                    >
                        <div class="imagen-parqueadero imagen-{{ ['uno', 'dos', 'tres', 'cuatro', 'cinco'][$idx % 5] }}">
                            <i class="fa-solid fa-square-parking"></i>
                        </div>
                        <div class="datos-parqueadero">
                            <h2>{{ $parq['nombre'] }}</h2>
                            <p><i class="fa-solid fa-location-dot"></i> {{ $parq['zona'] }}</p>
                            @if (!is_null($tarifa))
                                <strong>${{ number_format((int) $tarifa, 0, ',', '.') }} <span>/ hora</span></strong>
                            @else
                                <strong>Tarifa por confirmar</strong>
                            @endif
                            <small><i class="fa-solid fa-circle"></i> {{ $cupos }} {{ $cupos === 1 ? 'espacio disponible' : 'espacios disponibles' }}</small>
                        </div>
                        <button class="ver-parqueadero" type="button" aria-label="Ver {{ $parq['nombre'] }}">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </article>
                @endforeach
            </aside>

            <section class="mapa" aria-label="Mapa de parqueaderos">
                <div class="calles calle-horizontal"></div>
                <div class="calles calle-vertical"></div>
                <div class="calle-diagonal"></div>

                <span class="nombre-zona zona-suba">Suba</span>
                <span class="nombre-zona zona-usaquen">Usaquén</span>
                <span class="nombre-zona zona-chapinero">Chapinero</span>
                <span class="nombre-zona zona-centro">Centro</span>
                <span class="nombre-zona zona-bogota">BOGOTÁ</span>

                <button type="button" class="marcador marcador-uno activo" data-id="1" aria-label="Parqueadero Central">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>$2.500</span>
                </button>

                <button type="button" class="marcador marcador-dos" data-id="2" aria-label="Parqueadero La 78">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>$2.000</span>
                </button>

                <button type="button" class="marcador marcador-tres" data-id="3" aria-label="Parqueadero Zona T">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>$2.800</span>
                </button>

                <button type="button" class="marcador marcador-cuatro" data-id="4" aria-label="Parking Empresarial">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>$3.500</span>
                </button>

                <button type="button" class="marcador marcador-cinco" data-id="5" aria-label="Parqueadero Calle 100">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>$2.200</span>
                </button>

                <button type="button" class="ubicacion-actual" aria-label="Mi ubicación">
                    <i class="fa-solid fa-crosshairs"></i>
                </button>

                <div class="aviso-mapa">
                    <i class="fa-solid fa-circle-info"></i>
                    Mapa de demostración
                </div>
            </section>

            <aside class="detalle-parqueadero">
                <div class="foto-detalle">
                    <i class="fa-solid fa-square-parking"></i>
                    <span>Vista del parqueadero</span>
                </div>

                <div class="detalle-contenido">
                    <span class="etiqueta-disponible">
                        <i class="fa-solid fa-circle"></i>
                        Disponible
                    </span>

                    <h2 id="nombre-detalle">Parqueadero Don Rafa #1</h2>

                    <div class="direccion-detalle">
                        <i class="fa-solid fa-location-dot"></i>
                        <span id="direccion-detalle">Centro, Bogotá</span>
                    </div>

                    <div class="distancia">
                        <i class="fa-solid fa-route"></i>
                        <span id="distancia-detalle">A 0,8 km de la ubicación seleccionada</span>
                    </div>

                    <div class="separador"></div>

                    <div class="resumen-disponibilidad">
                        <span>Espacios disponibles</span>
                        <strong id="espacios-detalle">12</strong>
                    </div>

                    <div class="precio-detalle">
                        <span>Tarifa de referencia</span>
                        <strong id="precio-detalle">$2.500 <small>/ hora</small></strong>
                    </div>

                    <div class="informacion-extra">
                        <div>
                            <i class="fa-solid fa-clock"></i>
                            <span>Consulta los horarios del establecimiento</span>
                        </div>
                        <div>
                            <i class="fa-solid fa-car"></i>
                            <span>Disponibilidad según tipo de vehículo</span>
                        </div>
                    </div>

                    <button type="button" class="boton-reservar" id="boton-reservar">
                        <i class="fa-regular fa-calendar-check"></i>
                        Reservar espacio
                    </button>

                    <p class="nota-reserva">
                        La tarifa final dependerá del tiempo real de estacionamiento.
                    </p>
                </div>
            </aside>

        </section>

    </main>

    <footer id="contacto">

        <div class="contenido-footer">

            <div class="footer-logo">
                <img src="{{ asset('images/Logo_parkingnow.png') }}" alt="Parking-now">
                <p>
                    Estaciona sin complicaciones.
                </p>
            </div>

            <div class="footer-columna">
                <h3>
                    Parking-now
                </h3>
                <a href="#">
                    Inicio
                </a>
                <a href="#servicios">
                    Servicios
                </a>
                <a href="#tarifas">
                    Tarifas
                </a>
            </div>

            <div class="footer-columna">
                <h3>
                    Ayuda
                </h3>
                <a href="#">
                    Preguntas frecuentes
                </a>
                <a href="#">
                    Contacto
                </a>
                <a href="#">
                    PQRS
                </a>
            </div>

            <div class="footer-columna">
                <h3>
                    Síguenos
                </h3>
                <div class="redes">
                    <a href="https://www.instagram.com/parking.nowoficial/" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/profile.php?fb_profile_edit_entry_point=%7B%22click_point%22%3A%22edit_profile_button%22%2C%22feature%22%3A%22profile_header%22%7D&id=61594867521056&sk=about" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="copyright">
            <p>
                © 2026 Parking-now. Todos los derechos reservados.
            </p>
        </div>

    </footer>

</body>
</html>
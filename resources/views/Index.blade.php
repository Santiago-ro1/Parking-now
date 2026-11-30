
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking-now | Encuentra tu parqueadero</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/LOGO1.1.png') }}" type="image/x-icon">
    @vite(['resources/css/index.css','resources/js/index.js'])
</head>

<body>


    <section class="hero">



        <header class="navbar">

            <div class="logo">
                <img src="{{ asset('images/Logo_parkingnow.png') }}" alt="Logo Parking-now">
            </div>

            <nav class="menu">
                <a href="#inicio" class="activo">Inicio</a>
                <a href="#servicios" >Servicios</a>
                <a href="#tarifas">Tarifas</a>
                <a href="#contacto">Contacto</a>
            </nav>

            <div class="acciones">

                <a href="{{ route('Inicio_sesion') }}" class="btn-login">
                    <i class="fa-regular fa-user"></i>
                    Iniciar sesión
                </a>

                <a href="{{ route('register.show') }}" class="btn-cuenta">
                    Crear cuenta
                </a>

            </div>

        </header>
        <div class="contenido-hero">

            <div class="titulo-hero">
                <img src="{{ asset('images/Logo_parkingnow.png') }}" alt="" width="70%">

                <h1>
                    Tu parqueadero ideal,
                    <span>siempre cerca</span>
                </h1>

                <p style="font-size: 20px;">
                    Encuentra, reserva y disfruta de parqueaderos
                    seguros en las mejores ubicaciones de la ciudad.
                </p>

            </div>


            <div class="buscador">

                <div class="campo-busqueda">

                    <i class="fa-solid fa-location-dot"></i>

                    <div>
                        <span>Ubicación</span>
                        <input type="text" placeholder="¿Dónde quieres parquear?">
                    </div>

                </div>


                <div class="separador"></div>


                <div class="campo-busqueda">

                    <i class="fa-regular fa-calendar"></i>

                    <div>
                        <span>Fecha y hora</span>
                        <input type="text" placeholder="Selecciona cuándo">
                    </div>

                </div>

                <a href="{{ route('Reserva') }}">
                <button class="btn-buscar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                </a>

            </div>

        </div>

        <div class="tarjetas-navegacion">

            <a href="#inicio" class="tarjeta" style="color:#0d2947;">

                <div class="icono-tarjeta">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <h3>Inicio</h3>

                <p>
                    Reserva al instante
                </p>

            </a>


            <a href="#servicios" class="tarjeta" style="color:#0d2947;">

                <div class="icono-tarjeta">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <h3>Servicios</h3>

                <p>
                    Siempre comprometidos
                </p>

            </a>


            <a href="#tarifas" class="tarjeta" style="color:#0d2947;">

                <div class="icono-tarjeta">
                    <i class="fa-regular fa-calendar"></i>
                </div>

                <h3>Tarifas</h3>

                <p>
                    Nuestros planes
                </p>

            </a>


            <a href="#" class="tarjeta" style="color:#0d2947;">

                <div class="icono-tarjeta">
                    <i class="fa-regular fa-star"></i>
                </div>

                <h3>Reserva</h3>

                <p>
                    Efectúa tu reserva
                </p>

            </a>

        </div>

    </section>

    <section class="seccion servicios" id="servicios">

        <div class="titulo-seccion">

            <span>¿Qué ofrecemos?</span>

            <h2>
                Todo lo que necesitas
                para estacionar
            </h2>

            <p>
                Parking-now reúne en un solo lugar las herramientas
                necesarias para encontrar y reservar tu parqueadero.
            </p>

        </div>


        <div class="contenedor-servicios">

            <article class="servicio">

                <div class="icono-servicio">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <h3>
                    Encuentra tu parqueadero
                </h3>

                <p>
                    Busca parqueaderos según tu ubicación
                    y encuentra opciones disponibles cerca de ti.
                </p>

            </article>


            <article class="servicio">

                <div class="icono-servicio">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <h3>
                    Reserva tu espacio
                </h3>

                <p>
                    Selecciona el espacio que necesitas
                    y realiza tu reserva de manera sencilla.
                </p>

            </article>


            <article class="servicio">

                <div class="icono-servicio">
                    <i class="fa-solid fa-credit-card"></i>
                </div>

                <h3>
                    Pagos seguros
                </h3>

                <p>
                    Gestiona tus pagos y consulta la información
                    relacionada con tus reservas.
                </p>

            </article>


            <article class="servicio">

                <div class="icono-servicio">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <h3>
                    Ahorra tiempo
                </h3>

                <p>
                    Consulta la información antes de llegar
                    y evita perder tiempo buscando dónde estacionar.
                </p>

            </article>

        </div>

    </section>
    <section class="seccion como-funciona">

        <div class="titulo-seccion">

            <span>Así de fácil</span>

            <h2>
                ¿Cómo funciona Parking-now?
            </h2>

            <p>
                Encontrar un lugar para tu vehículo puede ser mucho más sencillo.
            </p>

        </div>


        <div class="pasos">

            <div class="paso">

                <div class="numero">
                    01
                </div>

                <h3>
                    Busca
                </h3>

                <p>
                    Ingresa la ubicación donde necesitas
                    encontrar un parqueadero.
                </p>

            </div>


            <div class="linea"></div>


            <div class="paso">

                <div class="numero">
                    02
                </div>

                <h3>
                    Selecciona
                </h3>

                <p>
                    Compara las opciones disponibles,
                    sus tarifas y características.
                </p>

            </div>


            <div class="linea"></div>


            <div class="paso">

                <div class="numero">
                    03
                </div>

                <h3>
                    Reserva
                </h3>

                <p>
                    Reserva tu espacio y llega con la
                    tranquilidad de tener dónde estacionar.
                </p>

            </div>

        </div>

    </section>

    <section class="seccion tarifas" id="tarifas">

        <div class="titulo-seccion">

            <span>Tarifas</span>

            <h2>
                Opciones para cada necesidad
            </h2>

            <p>
                Consulta diferentes alternativas de estacionamiento
                según tus necesidades.
            </p>

        </div>


        <div class="contenedor-tarifas">

            <article class="tarifa">

                <div class="icono-tarifa">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <h3>
                    Por minuto
                </h3>

                <p>
                    Paga de acuerdo con el tiempo
                    utilizado en el parqueadero.
                </p>

                <button type="button" class="btn-ver-detalles" data-modal="minuto" data-url="{{ route('Reserva') }}">
                    Ver detalles
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </article>


            <article class="tarifa destacada">

                <div class="icono-tarifa">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <h3>
                    Reserva
                </h3>

                <p>
                    Gestiona tu espacio con anticipación
                    y organiza mejor tu tiempo.
                </p>

                <button type="button" class="btn-ver-detalles" data-modal="reserva" data-url="{{ route('Reserva') }}">
                    Ver detalles
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </article>


            <article class="tarifa">

                <div class="icono-tarifa">
                    <i class="fa-solid fa-building"></i>
                </div>

                <h3>
                    Convenios
                </h3>

                <p>
                    Consulta beneficios y descuentos
                    disponibles mediante convenios.
                </p>

                <button type="button" class="btn-ver-detalles" data-modal="convenios" data-url="{{ route('register.show') }}">
                    Ver detalles
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

        

            </article>

        </div>

    </section>

    <section class="llamado">

        <div>

            <h2>
                Encuentra tu espacio
                antes de llegar.
            </h2>

            <p>
                Haz que estacionar sea una tarea mucho más sencilla.
            </p>

        </div>

        <a href="{{ route('Reserva') }}">
            Buscar parqueadero
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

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

                    <a href="https://www.instagram.com/parking.nowoficial/" target="_blank" rel="noopener neroferrer">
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
    
    <!-- Modal llamativo de detalles de tarifas -->
<div class="modal-tarifas-overlay" id="modalTarifas" aria-hidden="true">
    <div class="modal-tarifas" role="dialog" aria-modal="true" aria-labelledby="modalTarifaTitulo">
        <button type="button" class="cerrar-modal-tarifa" id="cerrarModalTarifa" aria-label="Cerrar ventana">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="modal-tarifa-encabezado">
            <div class="modal-tarifa-icono" id="modalTarifaIcono">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <span class="modal-tarifa-etiqueta" id="modalTarifaEtiqueta">MODALIDAD</span>
                <h3 id="modalTarifaTitulo">Por minuto</h3>
            </div>
        </div>

        <p class="modal-tarifa-descripcion" id="modalTarifaDescripcion"></p>

        <div class="modal-tarifa-resaltado" id="modalTarifaResaltado"></div>

        <ul class="modal-tarifa-beneficios" id="modalTarifaBeneficios"></ul>

        <div class="modal-tarifa-acciones">
            <button type="button" class="btn-modal-secundario" id="btnCerrarSecundario">Seguir explorando</button>
            <a href="#" class="btn-modal-primario" id="btnAccionModal">
                Ir a reservar
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

</body>

</html>
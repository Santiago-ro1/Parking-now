/*Definicion de clases en JS */
const notificacionBtn = document.querySelector('.notificacion i');
const panelNotificaciones = document.querySelector('.panel-notificaciones')
const perfilBtn = document.querySelector('.perfil');
const panelsesionBtn = document.querySelector('.panel-sesion')
const selectVehiculo = document.getElementById('Vehiculo')
const modalVehiculo = document.getElementById('modalVehiculo')
const cerrarModalBtn = document.getElementById('cerrarModal');
const formVehiculo = document.getElementById('formVehiculo');
/* Evento de mostrar notificaciones al momento de oprimir la campanita */
notificacionBtn.addEventListener ('click', function(evento)   {
    evento.stopPropagation();
    panelNotificaciones.classList.toggle('oculto');
});
/*Para cuando oprima afuera del cuadro se ponga la clase oculto y se oculte */
document.addEventListener('click', function(evento){
    if(!panelNotificaciones.contains(evento.target)){
        panelNotificaciones.classList.add('oculto')
    }
});
/**Para presionar con la letra esc y se cierre el panel de notificaiones */
document.addEventListener('keydown', function(evento){
    if (evento.key === 'Escape'){
        panelNotificaciones.classList.add('oculto')
    }
});
/*Mostrar opciones de cuenta */
perfilBtn.addEventListener('click', function(evento){
    evento.stopPropagation();
    panelsesionBtn.classList.toggle('oculto')
});
/* Hacer que se salga cuando hace un click afuera*/
document.addEventListener('click', function(evento){
    if (!panelsesionBtn.contains(evento.target)){
        panelsesionBtn.classList.add('oculto')
    }
});
function cerrarModal(){
    modalVehiculo.classList.add('oculto');
}
cerrarModalBtn.addEventListener('click', cerrarModal);

modalVehiculo.addEventListener('click', function(evento){
    if (evento.target === modalVehiculo) {
        cerrarModal();
    }
});
document.addEventListener('keydown', function(evento){
    if (evento.key === 'Escape') {
        cerrarModal();
    }
});
formVehiculo.addEventListener('submit', function(evento){
    evento.preventDefault();

    const tipoSeleccionado = document.querySelector('input[name="tipo-vehiculo"]:checked').value;
    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const anio = document.getElementById('anio').value;
    const placa = document.getElementById('placa').value;
    const color = document.getElementById('color').value;

    const vehiculoData = {
        tipo_vehiculo: tipoSeleccionado, 
        marca: marca,
        linea: modelo,
        anio: anio,
        placa: placa,
        color: color
    };

    sessionStorage.setItem('vehiculoNuevo', JSON.stringify(vehiculoData));

   const nuevaOpcion = document.createElement('option');
    nuevaOpcion.value = placa;
    nuevaOpcion.textContent = `${marca} ${modelo} ${anio} - ${placa}`;
    nuevaOpcion.dataset.tipo = tipoSeleccionado;
    nuevaOpcion.dataset.marca = marca;
    nuevaOpcion.dataset.linea = modelo;
    nuevaOpcion.dataset.anio = anio;
    nuevaOpcion.dataset.color = color;
    
    selectVehiculo.appendChild(nuevaOpcion);
    selectVehiculo.value = placa;
    
    formVehiculo.reset();
    cerrarModal();
});
// Funcion para que cambie dependiendo de la marca elegida
const marcasPorTipo = {
    Carro: ["Chevrolet", "Renault", "Mazda", "Kia", "Toyota"],
    Moto: ["Yamaha", "Honda", "Suzuki", "AKT", "Bajaj"]
};
const selectMarca = document.getElementById('marca');

function actualizarMarcas(tipo){
    selectMarca.innerHTML = '<option value="" disabled selected>Selecciona una marca</option>';

    const listaDeMarcas = marcasPorTipo[tipo];

    listaDeMarcas.forEach(function(marca){
        const opcion = document.createElement('option');
        opcion.value = marca;
        opcion.textContent = marca;
        selectMarca.appendChild(opcion);
    });
}
const radiosVehiculo = document.querySelectorAll('input[name="tipo-vehiculo"]');
const inputPlaca = document.getElementById('placa')

inputPlaca.addEventListener('input', function () {
    this.value = this.value.toUpperCase();
});

radiosVehiculo.forEach(function (radio) {
    radio.addEventListener('change', function (evento) {
        const tipoElegido = evento.target.value; // "Carro" o "Moto"
        actualizarMarcas(tipoElegido);

        if (tipoElegido === 'Carro') {
            inputPlaca.maxLength = 6;
            inputPlaca.pattern = '[A-Z]{3}[0-9]{3}';
            inputPlaca.placeholder = 'ej. ABC123';
            inputPlaca.title = '3 letras seguidas de 3 números, ej. ABC123';
        } else {
            inputPlaca.maxLength = 7;
            inputPlaca.pattern = '[A-Z]{3}[0-9]{2}([A-Z]|[0-9][A-Z])';
            inputPlaca.placeholder = 'ej. CSJ67D o ABC13D';
            inputPlaca.title = '3 letras + 2 números + 1 letra, o 3 letras + 2 números + 1 dígito + 1 letra';
        }
    });
});
selectVehiculo.addEventListener('change', function(evento){
    if (evento.target.value === 'agregar') {
        modalVehiculo.classList.remove('oculto');
        selectVehiculo.value = '';
        actualizarMarcas('Carro');
    }
});
//Boton de cancelar reserva
const btnCancelar = document.querySelector('.btn-cancelar');

if (btnCancelar) {
    btnCancelar.addEventListener('click', function () {
        const confirmado = confirm('¿Estás seguro de que quieres cancelar la reserva?');

        if (confirmado) {
            const tarjetaReserva = document.querySelector('.reserva-activa');
            const SideDerecho = document.querySelector('.side-derecho');
            if (tarjetaReserva) tarjetaReserva.remove();

            const mensaje = document.createElement('p');
            mensaje.textContent = 'No tienes reservas activas en este momento.';
            mensaje.style.color = '#888';
            mensaje.style.textAlign = 'center';
            if (SideDerecho) SideDerecho.appendChild(mensaje);
        }
    });
}
//Boton para abrir y cerrar Btndetalles
const Btndetalles = document.querySelector('.btn-detalles');
const modalDetalles = document.getElementById('modalDetalles');
const cerrarDetallesBtn = document.getElementById('cerrarModalDetalles');

if (Btndetalles && modalDetalles) {
    Btndetalles.addEventListener('click', function () {
        modalDetalles.classList.remove('oculto');
    });
}
function cerrarModalDetalles() {
    if (modalDetalles) modalDetalles.classList.add('oculto');
}
if (cerrarDetallesBtn) {
    cerrarDetallesBtn.addEventListener('click', cerrarModalDetalles);
}
if (modalDetalles) {
    modalDetalles.addEventListener('click', function (evento) {
        if (evento.target === modalDetalles) {
            cerrarModalDetalles();
        }
    });
}
//Enlace hacia buscar disponibilidad
const formBuscar = document.querySelector('.search form');


formBuscar.addEventListener('submit', function (evento) {
    evento.preventDefault();

    const selectParq = document.getElementById('parqueadero');
    const opcionParq = selectParq && selectParq.selectedIndex >= 0
        ? selectParq.options[selectParq.selectedIndex]
        : null;

    const tieneSeleccion = selectParq && selectParq.selectedIndex > 0 && opcionParq;

    const parqueaderoSeleccionado = tieneSeleccion
        ? {
            id: selectParq.value || opcionParq.dataset.nombre,
            nombre: opcionParq.dataset.nombre || opcionParq.textContent.trim(),
            zona: opcionParq.dataset.zona || '',
            capacidad: Number(opcionParq.dataset.capacidad || 0),
            tarifa: opcionParq.dataset.tarifa || ''
        }
        : null;

    // Top 3 parqueaderos con más capacidad a partir de las opciones disponibles en el select
    const top3Parqueaderos = Array.from(selectParq?.options || [])
        .filter((opt) => opt.value !== '')
        .map((opt) => ({
            id: opt.value,
            nombre: opt.dataset.nombre || opt.textContent.trim(),
            zona: opt.dataset.zona || '',
            capacidad: Number(opt.dataset.capacidad || 0),
            tarifa: opt.dataset.tarifa || ''
        }))
        .sort((a, b) => b.capacidad - a.capacidad)
        .slice(0, 3);

    sessionStorage.setItem('parqueaderoSeleccionado', JSON.stringify(parqueaderoSeleccionado));
    sessionStorage.setItem('top3Parqueaderos', JSON.stringify(top3Parqueaderos));

    const selectVehiculo = document.getElementById('Vehiculo');
    const opcion = selectVehiculo.options[selectVehiculo.selectedIndex];

    if (selectVehiculo && selectVehiculo.value && selectVehiculo.value !== 'agregar' && opcion) {
        const vehiculoExistente = {
            tipo_vehiculo: opcion.dataset.tipo || 'Carro',
            marca: opcion.dataset.marca || '',
            linea: opcion.dataset.linea || opcion.dataset.modelo || '',
            anio: opcion.dataset.anio || '',
            placa: opcion.value || '',
            color: opcion.dataset.color || ''
        };
        sessionStorage.setItem('vehiculoNuevo', JSON.stringify(vehiculoExistente));
    }

    const datosBusqueda = {
        zona: document.getElementById('zona').value,
        parqueadero: document.getElementById('parqueadero').value,
        vehiculo: selectVehiculo ? selectVehiculo.value : '',
        vehiculoDatos: opcion && selectVehiculo && selectVehiculo.value !== 'agregar'
            ? {
                placa: opcion.value || '',
                marca: opcion.dataset.marca || '',
                linea: opcion.dataset.linea || opcion.dataset.modelo || '',
                anio: opcion.dataset.anio || ''
            }
            : null,
        fecha: document.getElementById('Fecha').value,
        hora: document.getElementById('hora-entrada').value
    };

    localStorage.setItem('busquedaActual', JSON.stringify(datosBusqueda));

    const tipoVehiculo = opcion ? (opcion.dataset.tipo || '') : '';
    const params = new URLSearchParams({
        zona: document.getElementById('zona').value,
        tipo_vehiculo: tipoVehiculo
    });

    window.location.href = `/Reserva?${params.toString()}`;
});
//Options de ña fecha
const fechaReserva = document.getElementById('Fecha');

if (fechaReserva) {
    const opcionInicial = fechaReserva.querySelector('option[value=""]');
    fechaReserva.innerHTML = '';

    if (opcionInicial) {
        fechaReserva.appendChild(opcionInicial);
    } else {
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.disabled = true;
        placeholder.selected = true;
        placeholder.textContent = 'Selecciona una fecha';
        fechaReserva.appendChild(placeholder);
    }

    const hoy = new Date();

    for (let i = 0; i < 3; i++) {
        const fecha = new Date(hoy);
        fecha.setDate(hoy.getDate() + i);

        const anio = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0');
        const dia = String(fecha.getDate()).padStart(2, '0');

        const opcion = document.createElement('option');
        opcion.value = `${anio}-${mes}-${dia}`;
        opcion.textContent = fecha.toLocaleDateString('es-CO', {
            weekday: 'long',
            day: 'numeric',
            month: 'long'
        });

        fechaReserva.appendChild(opcion);
    }
}
localStorage.getItem('busquedaActual')

//Li parking 3
document.querySelectorAll('.parking-lot .lot[data-nombre]').forEach((item) => {
    item.addEventListener('click', () => {
        const nombre = (item.dataset.nombre || '').trim();
        if (!nombre) return;

        const seleccionado = {
            id: item.dataset.id || '',
            nombre,
            capacidad: Number(item.dataset.capacidad || 0),
            tarifa: item.dataset.tarifa || '',
            horario: item.dataset.horario || ''
        };

        sessionStorage.setItem('parqueaderoSeleccionado', JSON.stringify(seleccionado));
        sessionStorage.setItem('nombreParqueaderoReserva', nombre);

        const busquedaActual = JSON.parse(localStorage.getItem('busquedaActual') || '{}');
        busquedaActual.zona = nombre;
        busquedaActual.parqueadero = item.dataset.id || nombre;
        busquedaActual.parqueaderoDatos = seleccionado;
        localStorage.setItem('busquedaActual', JSON.stringify(busquedaActual));

        window.location.href = '/Reserva';
    });
});

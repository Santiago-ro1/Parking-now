        (function () {
            const datosModal = {
                minuto: {
                    etiqueta: 'PAGO FLEXIBLE',
                    titulo: 'Por minuto',
                    icono: 'fa-solid fa-clock',
                    descripcion: 'Ideal para diligencias rápidas, compras o visitas cortas donde solo pagas por el tiempo real que permanece tu vehículo.',
                    resaltado: 'Cobro transparente según permanencia • Sin cargos por horas completas no usadas',
                    beneficios: [
                        'Control claro del tiempo desde el ingreso hasta la salida.',
                        'Perfecto para vueltas cortas en zonas concurridas.',
                        'Consulta disponibilidad antes de desplazarte.'
                    ],
                    textoBoton: 'Buscar parqueadero',
                    enlace: '{{ route("Reserva") }}'
                },
                reserva: {
                    etiqueta: 'CUPOS ASEGURADOS',
                    titulo: 'Reserva anticipada',
                    icono: 'fa-solid fa-calendar-days',
                    descripcion: 'Asegura tu espacio antes de salir de casa u oficina y evita dar vueltas buscando cupo en horas de alta demanda.',
                    resaltado: 'Cupo garantizado a tu llegada • Planeación por fecha y hora',
                    beneficios: [
                        'Elige ubicación y horario con anticipación.',
                        'Reduce tiempos de espera al llegar al parqueadero.',
                        'Administra tus reservas desde tu cuenta en Parking-now.'
                    ],
                    textoBoton: 'Efectuar reserva',
                    enlace: '{{ route("Reserva") }}'
                },
                convenios: {
                    etiqueta: 'BENEFICIOS Y ALIANZAS',
                    titulo: 'Convenios',
                    icono: 'fa-solid fa-building',
                    descripcion: 'Accede a condiciones especiales, tarifas preferenciales o beneficios asociados a comercios, empresas o aliados.',
                    resaltado: 'Tarifas y ventajas especiales según alianza activa',
                    beneficios: [
                        'Beneficios pensados para visitantes frecuentes o aliados.',
                        'Validación ágil en los puntos habilitados.',
                        'Ideal para combinar con tus planes de estacionamiento.'
                    ],
                    textoBoton: 'Crear cuenta',
                    enlace: '{{ route("register.show") }}'
                }
            };

            const overlay = document.getElementById('modalTarifas');
            const btnsAbrir = document.querySelectorAll('.btn-ver-detalles');
            const btnCerrar = document.getElementById('cerrarModalTarifa');
            const btnSecundario = document.getElementById('btnCerrarSecundario');

            const elIcono = document.getElementById('modalTarifaIcono');
            const elEtiqueta = document.getElementById('modalTarifaEtiqueta');
            const elTitulo = document.getElementById('modalTarifaTitulo');
            const elDescripcion = document.getElementById('modalTarifaDescripcion');
            const elResaltado = document.getElementById('modalTarifaResaltado');
            const elBeneficios = document.getElementById('modalTarifaBeneficios');
            const elAccion = document.getElementById('btnAccionModal');
            

            function abrirModal(clave) {
                const info = datosModal[clave];
                if (!info) return;

                elIcono.innerHTML = `<i class="${info.icono}"></i>`;
                elEtiqueta.textContent = info.etiqueta;
                elTitulo.textContent = info.titulo;
                elDescripcion.textContent = info.descripcion;
                elResaltado.textContent = info.resaltado;
                elBeneficios.innerHTML = info.beneficios
                    .map((item) => `<li><i class="fa-solid fa-circle-check"></i><span>${item}</span></li>`)
                    .join('');
                elAccion.innerHTML = `${info.textoBoton} <i class="fa-solid fa-arrow-right"></i>`;
                elAccion.setAttribute('href', info.enlace);

                overlay.classList.add('activo');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function cerrarModal() {
                overlay.classList.remove('activo');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            btnsAbrir.forEach((btn) => {
                btn.addEventListener('click', () => abrirModal(btn.dataset.modal));
            });

            btnCerrar.addEventListener('click', cerrarModal);
            btnSecundario.addEventListener('click', cerrarModal);

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) cerrarModal();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay.classList.contains('activo')) {
                    cerrarModal();
                }
            });
        })();
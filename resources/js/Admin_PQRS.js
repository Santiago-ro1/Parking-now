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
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
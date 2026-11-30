(function () {
            const btnMenu = document.getElementById('btnMenuAdmin');
            const barraLateral = document.querySelector('.barra-lateral');
            if (btnMenu && barraLateral) {
                btnMenu.addEventListener('click', () => {
                    barraLateral.classList.toggle('abierta');
                });
            }

            const tabButtons = Array.from(document.querySelectorAll('.tab-btn'));
            const form = document.getElementById('formFiltrosReportes');
            const buscarTexto = document.getElementById('buscarTexto');
            const filtroEstado = document.getElementById('filtroEstado');
            const fechaDesde = document.getElementById('fechaDesde');
            const fechaHasta = document.getElementById('fechaHasta');
            const ordenarPor = document.getElementById('ordenarPor');
            const btnLimpiar = document.getElementById('btnLimpiarFiltros');
            const btnResetVacio = document.getElementById('btnResetVacio');
            const btnImprimir = document.getElementById('btnImprimir');
            const btnExportar = document.getElementById('btnExportarCsv');
            const tbody = document.getElementById('cuerpoTablaReportes');
            const todasLasFilas = Array.from(tbody.querySelectorAll('tr'));
            const contador = document.getElementById('contadorRegistros');
            const estadoVacio = document.getElementById('estadoVacio');

            const kpiMontoTotal = document.getElementById('kpiMontoTotal');
            const kpiTotalRegistros = document.getElementById('kpiTotalRegistros');

            const modal = document.getElementById('modalDetalle');
            const modalTitulo = document.getElementById('modalTitulo');
            const modalContenido = document.getElementById('modalContenido');
            const cerrarModal = document.getElementById('cerrarModal');
            const btnAceptarModal = document.getElementById('btnAceptarModal');

            let categoriaActiva = 'todos';

            const formatoCOP = new Intl.NumberFormat('es-CO', {
                style: 'currency',
                currency: 'COP',
                maximumFractionDigits: 0
            });

            const chartIngresos = new Chart(document.getElementById('graficoIngresos').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Monto (COP)',
                        data: [],
                        backgroundColor: '#1d4ed8',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (val) => '$' + Number(val).toLocaleString('es-CO') }
                        }
                    }
                }
            });

            const chartCategorias = new Chart(document.getElementById('graficoCategorias').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Ingresos', 'Reservas', 'Convenios', 'PQRS'],
                    datasets: [{
                        data: [0, 0, 0, 0],
                        backgroundColor: ['#1d4ed8', '#3b82f6', '#0ea5e9', '#93c5fd'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            function ordenarFilas(filas) {
                const criterio = ordenarPor.value;
                return filas.sort((a, b) => {
                    if (criterio === 'fecha-desc') return b.dataset.fecha.localeCompare(a.dataset.fecha);
                    if (criterio === 'fecha-asc') return a.dataset.fecha.localeCompare(b.dataset.fecha);
                    if (criterio === 'monto-desc') return Number(b.dataset.monto) - Number(a.dataset.monto);
                    if (criterio === 'monto-asc') return Number(a.dataset.monto) - Number(b.dataset.monto);
                    return 0;
                });
            }

            function actualizarGraficos(filasVisibles) {
                const porFecha = {};
                const conteoCat = { ingresos: 0, reservas: 0, convenios: 0, pqrs: 0 };

                filasVisibles.forEach((fila) => {
                    const fecha = fila.dataset.fecha;
                    const monto = Number(fila.dataset.monto) || 0;
                    const cat = fila.dataset.categoria;
                    porFecha[fecha] = (porFecha[fecha] || 0) + monto;
                    if (Object.prototype.hasOwnProperty.call(conteoCat, cat)) {
                        conteoCat[cat] += 1;
                    }
                });

                const fechasOrdenadas = Object.keys(porFecha).sort();
                chartIngresos.data.labels = fechasOrdenadas;
                chartIngresos.data.datasets[0].data = fechasOrdenadas.map((f) => porFecha[f]);
                chartIngresos.update();

                chartCategorias.data.datasets[0].data = [
                    conteoCat.ingresos,
                    conteoCat.reservas,
                    conteoCat.convenios,
                    conteoCat.pqrs
                ];
                chartCategorias.update();
            }

            function filtrarYRenderizar() {
                const texto = buscarTexto.value.trim().toLowerCase();
                const estado = filtroEstado.value;
                const desde = fechaDesde.value;
                const hasta = fechaHasta.value;

                const filasOrdenadas = ordenarFilas([...todasLasFilas]);
                const visibles = [];

                filasOrdenadas.forEach((fila) => {
                    tbody.appendChild(fila);
                    const coincideCat = categoriaActiva === 'todos' || fila.dataset.categoria === categoriaActiva;
                    const coincideEstado = estado === 'todos' || fila.dataset.estado === estado;
                    const coincideDesde = !desde || fila.dataset.fecha >= desde;
                    const coincideHasta = !hasta || fila.dataset.fecha <= hasta;
                    const coincideTexto = !texto || fila.innerText.toLowerCase().includes(texto);

                    const mostrar = coincideCat && coincideEstado && coincideDesde && coincideHasta && coincideTexto;
                    fila.style.display = mostrar ? '' : 'none';
                    if (mostrar) visibles.push(fila);
                });

                const sumaMontos = visibles.reduce((acc, f) => acc + (Number(f.dataset.monto) || 0), 0);
                kpiMontoTotal.textContent = formatoCOP.format(sumaMontos);
                kpiTotalRegistros.textContent = String(visibles.length);
                contador.textContent = `Mostrando ${visibles.length} de ${todasLasFilas.length} registros`;
                estadoVacio.hidden = visibles.length > 0;

                actualizarGraficos(visibles);
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    tabButtons.forEach((b) => b.classList.remove('activa'));
                    btn.classList.add('activa');
                    categoriaActiva = btn.dataset.tab;
                    filtrarYRenderizar();
                });
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                filtrarYRenderizar();
            });

            [buscarTexto, filtroEstado, fechaDesde, fechaHasta, ordenarPor].forEach((el) => {
                el.addEventListener('input', filtrarYRenderizar);
                el.addEventListener('change', filtrarYRenderizar);
            });

            function limpiarFiltros() {
                categoriaActiva = 'todos';
                tabButtons.forEach((b) => b.classList.toggle('activa', b.dataset.tab === 'todos'));
                buscarTexto.value = '';
                filtroEstado.value = 'todos';
                fechaDesde.value = '';
                fechaHasta.value = '';
                ordenarPor.value = 'fecha-desc';
                filtrarYRenderizar();
            }

            btnLimpiar.addEventListener('click', limpiarFiltros);
            btnResetVacio.addEventListener('click', limpiarFiltros);

            tbody.addEventListener('click', (e) => {
                const boton = e.target.closest('.btn-ver-detalle');
                if (!boton) return;
                const d = boton.closest('tr').dataset;
                modalTitulo.textContent = `Registro ${d.codigo}`;
                modalContenido.innerHTML = `
                    <p><strong>Fecha:</strong> ${d.fecha}</p>
                    <p><strong>Categoría:</strong> ${d.categoria.toUpperCase()}</p>
                    <p><strong>Sede / Referencia:</strong> ${d.sede}</p>
                    <p><strong>Estado:</strong> ${d.estado}</p>
                    <p><strong>Monto:</strong> ${formatoCOP.format(Number(d.monto) || 0)}</p>
                    <p><strong>Observaciones:</strong> ${d.detalle}</p>
                `;
                modal.hidden = false;
            });

            function ocultarModal() { modal.hidden = true; }
            cerrarModal.addEventListener('click', ocultarModal);
            btnAceptarModal.addEventListener('click', ocultarModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) ocultarModal(); });

            btnImprimir.addEventListener('click', () => window.print());

            btnExportar.addEventListener('click', () => {
                const filasVisibles = todasLasFilas.filter((f) => f.style.display !== 'none');
                const encabezado = '"Código","Fecha","Categoría","Sede","Descripción","Estado","Monto"';
                const lineas = filasVisibles.map((f) => {
                    const d = f.dataset;
                    const desc = f.children[4].innerText.trim().replace(/"/g, '""');
                    return `"${d.codigo}","${d.fecha}","${d.categoria}","${d.sede}","${desc}","${d.estado}","${d.monto}"`;
                });
                const csv = [encabezado, ...lineas].join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `reporte_parking_now_${new Date().toISOString().slice(0, 10)}.csv`;
                a.click();
                URL.revokeObjectURL(url);
            });

            filtrarYRenderizar();
        })();
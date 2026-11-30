        (function () {
            const btnMenu = document.getElementById('btnMenuAdmin');
            const barraLateral = document.querySelector('.barra-lateral');
            if (btnMenu && barraLateral) {
                btnMenu.addEventListener('click', () => {
                    barraLateral.classList.toggle('abierta');
                });
            }

            const tabButtons = Array.from(document.querySelectorAll('.tab-btn'));
            const paneles = Array.from(document.querySelectorAll('.config-card[data-panel]'));
            const form = document.getElementById('formConfiguracion');
            const btnRestablecer = document.getElementById('btnRestablecerConfig');
            const alerta = document.getElementById('alertaGuardado');
            const mensajeAlerta = document.getElementById('mensajeAlerta');

            function mostrarPanel(seccion) {
                tabButtons.forEach((btn) => {
                    btn.classList.toggle('activa', btn.dataset.seccion === seccion);
                });

                paneles.forEach((panel) => {
                    const mostrar = seccion === 'general' ? true : panel.dataset.panel === seccion;
                    panel.hidden = !mostrar;
                });
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => mostrarPanel(btn.dataset.seccion));
            });

            function mostrarAlerta(texto) {
                mensajeAlerta.textContent = texto;
                alerta.hidden = false;
                alerta.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                mostrarAlerta('Cambios guardados en la interfaz de configuración.');
            });

            btnRestablecer.addEventListener('click', () => {
                form.reset();
                mostrarPanel('general');
                mostrarAlerta('Valores restablecidos a los predeterminados.');
            });
        })();
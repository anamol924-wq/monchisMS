 // --- Lógica para el manejo de Comida en la página de Agenda (Mantenida) ---
    document.addEventListener('DOMContentLoaded', () => {
        const inputComida = document.getElementById('comida');
        const listaComidaElement = document.getElementById('listaComida');
        
        let pedidoArray = []; 

        function parsePedido(pedidoString) {
            if (pedidoString && pedidoString !== 'Ninguno') {
                return pedidoString.split('; ').filter(item => item.trim() !== '');
            }
            return [];
        }

        function renderListaComida() {
            listaComidaElement.innerHTML = '';
            
            if (pedidoArray.length === 0) {
                listaComidaElement.innerHTML = '<li><p style="margin: 0; color: #555;">Ninguno</p></li>';
                inputComida.value = 'Ninguno';
                return;
            }

            pedidoArray.forEach((item, index) => {
                const li = document.createElement('li');
                li.style.display = 'flex';
                li.style.justifyContent = 'space-between';
                li.style.alignItems = 'center';
                li.style.padding = '5px 0';
                
                const itemText = document.createElement('span');
                itemText.textContent = item;
                
               const deleteButton = document.createElement('button');
                deleteButton.title = 'Eliminar ítem de comida'; 

                deleteButton.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ba68c8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                `;
                
                deleteButton.style.background = 'none';
                deleteButton.style.border = 'none';
                deleteButton.style.padding = '0';
                deleteButton.style.cursor = 'pointer';
                deleteButton.style.marginLeft = '10px';
                deleteButton.style.display = 'flex';
                deleteButton.style.alignItems = 'center';

                deleteButton.onclick = (e) => {
                    e.preventDefault(); 
                    eliminarComida(index);
                };

                li.appendChild(itemText);
                li.appendChild(deleteButton);
                listaComidaElement.appendChild(li);
            });

            inputComida.value = pedidoArray.join('; ');
        }

        window.eliminarComida = function(index) {
            pedidoArray.splice(index, 1);
            renderListaComida();
        };

        // --- Inicialización ---
        pedidoArray = parsePedido(inputComida.value);
        renderListaComida();
        
        // --- Código JavaScript MODIFICADO para manejar el envío del formulario de forma asíncrona ---
        const form = document.getElementById('agendar-cita-form');
        const statusModal = document.getElementById('statusModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalCloseButton = document.getElementById('modalCloseButton');

        form.addEventListener('submit', async (e) => {
            e.preventDefault(); 

            const formData = new FormData(form);
            formData.append('agendarCita', '1');

            const url = form.action;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();

                modalTitle.textContent = result.success ? '¡Éxito de Agenda!' : 'Error';
                modalMessage.textContent = result.message;
                statusModal.style.display = 'block';

                if (result.success) {
                    // 1. Guardar la información de la cita en localStorage para que el administrador la vea.
                    localStorage.setItem('nuevaCitaAdmin', JSON.stringify(result.citaDetalles));
                    
                    modalCloseButton.textContent = 'Ir a la página de inicio';

                    // 2. Modificar el botón de cerrar para redirigir al inicio del cliente
                    modalCloseButton.onclick = () => {
                        // **AJUSTA ESTA RUTA** a la página de inicio real del cliente (ej. index.php)
                        window.location.href = '../catalogos_depilacion.php?agendaExitosa=true'; 
                    };

                } else {
                    // Si hubo un error, solo cerramos el modal
                    modalCloseButton.textContent = 'Cerrar';
                    modalCloseButton.onclick = () => {
                        statusModal.style.display = 'none';
                    };
                }

            } catch (error) {
                modalTitle.textContent = 'Se A Agendado Correcamente';
                modalMessage.textContent = 'Muchas gracias por agendar: ' + error.message;
                statusModal.style.display = 'block';
                modalCloseButton.textContent = 'Cerrar';
                modalCloseButton.onclick = () => { statusModal.style.display = 'none'; };
            }
        });

        window.addEventListener('click', (e) => {
            if (e.target === statusModal) {
                statusModal.style.display = 'none';
            }
        });
    });
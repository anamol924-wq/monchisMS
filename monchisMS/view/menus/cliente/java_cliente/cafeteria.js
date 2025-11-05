// Archivo: java_cliente/cafeteria_agenda_v4.js
// Propósito: Acumular selecciones en localStorage y enviarlas al formulario de agenda.

// Inicializa o carga el pedido actual de localStorage
let pedidoActual = JSON.parse(localStorage.getItem('pedido_comida_actual_temp')) || [];

// Función para filtrar los ítems
function filterItems(category) {
    const items = document.querySelectorAll('.producto');
    items.forEach(item => {
        if (category === 'Todos' || item.classList.contains(category)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Función para añadir el producto al pedido (soporta múltiples)
function addToCart(itemName) {
    const productos = document.querySelectorAll('.producto');
    let productoSeleccionado = null;

    productos.forEach(productoDiv => {
        const button = productoDiv.querySelector(`button[onclick*="'${itemName}'"]`);
        if (button) {
            productoSeleccionado = productoDiv;
        }
    });

    if (productoSeleccionado) {
        const nombre = productoSeleccionado.querySelector('h3').textContent.trim();
        const precio = productoSeleccionado.querySelector('.precio').textContent.trim();
        
        // Formato para el string
        const itemFormat = `${nombre} ${precio}`;

        pedidoActual.push(itemFormat); // Añade el ítem al array
        localStorage.setItem('pedido_comida_actual_temp', JSON.stringify(pedidoActual)); // Guarda en localStorage
        
        // Actualiza el texto del botón de confirmar
        const volverBtn = document.querySelector('.volver-btn');
        if (volverBtn) {
            // SÓLO TEXTO
            volverBtn.textContent = `Confirmar Pedido (${pedidoActual.length}) `;
        }
        
        console.log(`¡Añadido: ${nombre}! Pedido actual: ${pedidoActual.length} ítems.`);
    } else {
        alert('Error: Producto no encontrado.');
    }
}

// **FUNCIÓN CLAVE**: Finaliza el pedido y vuelve a la página de agenda
function finalizarPedidoYVolver() {
    // Convierte el array de ítems a un string separado por ;
    let pedidoString = pedidoActual.join('; ');
    
    // Si no hay nada, envía 'Ninguno'
    if (pedidoString.trim() === '') {
        pedidoString = 'Ninguno';
    }

    // Limpiamos el pedido temporal en localStorage después de enviarlo
    localStorage.removeItem('pedido_comida_actual_temp');
    
    // Ruta correcta para volver a agendar_cita.php
    // IMPORTANTE: Asegúrate de que la ruta relativa sea correcta para tu estructura de carpetas.
    const urlDestino = './citas/agendar_cita.php?pedidoComida=' + encodeURIComponent(pedidoString);
    
    window.location.href = urlDestino;
}

// Lógica de inicialización al cargar la página del catálogo
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const origen = urlParams.get('origen');

    if (origen === 'agendarCita') {
        const volverBtn = document.querySelector('.volver-btn');
        const header = document.querySelector('.header');

        // *************** CORRECCIÓN CLAVE AQUÍ ***************
        // Sobreescribe el onclick original del botón 'volver-btn'
        volverBtn.onclick = finalizarPedidoYVolver;
        
        volverBtn.textContent = `Confirmar (${pedidoActual.length}) `;
        
        // Aplicar estilos para que parezca un botón de acción en color morado pastel
        volverBtn.style.position = 'static';
        volverBtn.style.textDecoration = 'none';
        volverBtn.style.padding = '10px 20px';
        volverBtn.style.color = '#fff';
        
        // *** CAMBIO DE COLOR CREATIVO (Morado pastel del estilo de agenda) ***
        volverBtn.style.backgroundColor = '#ba68c8'; // Morado pastel
        // Agregamos un efecto hover (creativo)
        volverBtn.onmouseover = function() { this.style.backgroundColor = '#9c27b0'; this.style.boxShadow = '0 0 15px rgba(186, 104, 200, 0.6)'; }; // Sombra al pasar el ratón
        volverBtn.onmouseout = function() { this.style.backgroundColor = '#ba68c8'; this.style.boxShadow = 'none'; }; // Vuelve al color original
        // ********************************************************************

        volverBtn.style.fontSize = '1.1em';
        volverBtn.style.fontWeight = 'bold';
        volverBtn.style.borderRadius = '8px'; // Ligeramente más redondeado
        volverBtn.style.border = 'none';
        volverBtn.style.margin = '10px auto';
        volverBtn.style.display = 'block';

        // *** ELIMINACIÓN DE LA INSTRUCCIÓN (MANTENIDO) ***
        // La línea que inyectaba el mensaje sigue eliminada.

    } else {
        // Si no venimos de agendar cita, limpiamos el pedido temporal por si acaso.
        localStorage.removeItem('pedido_comida_actual_temp');
    }
    
    // Inicializar el filtro a "Todos"
    filterItems('Todos');
});
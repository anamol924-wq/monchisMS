<?php
session_start();

// La clave de la sesión para los servicios
$session_key = 'servicios';

// 1. Si se reciben servicios desde la URL (como JSON), decodificarlos
if (isset($_GET['servicios'])) {
    $nuevos_servicios = json_decode($_GET['servicios'], true);

    // Reemplazamos los servicios en sesión con la lista COMPLETA que viene del catálogo o de la función de eliminar.
    $_SESSION[$session_key] = is_array($nuevos_servicios) ? $nuevos_servicios : [];
} 

$servicios = $_SESSION[$session_key] ?? [];

// **LÓGICA PARA COMIDA**
// Si se recibe comida desde la URL, guardarla en sesión
if (isset($_GET['pedidoComida'])) {
    $_SESSION['pedido_comida'] = htmlspecialchars($_GET['pedidoComida']);
} else {
    // Si no viene por GET, inicializar o cargar desde sesión
    $_SESSION['pedido_comida'] = $_SESSION['pedido_comida'] ?? 'Ninguno';
}
// El valor de la comida para el formulario
$pedido_comida = $_SESSION['pedido_comida'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agendar Cita | Salón de Belleza</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #fce4ec; /* Rosa pastel suave */
    color: #555; /* Color de texto base */
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
}

/* Estilo del encabezado */
.header {
    width: 100%;
    background-color: #fff;
    color: #555;
    padding: 1.5rem 2rem;
    border-bottom: 3px solid #f8bbd0; /* Borde rosa */
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.volver-btn {
    background: none;
    border: none;
    font-size: 1.8rem;
    color: #ba68c8; /* Morado pastel vibrante */
    cursor: pointer;
    position: absolute;
    left: 2rem;
    text-decoration: none;
    transition: color 0.2s;
}

.volver-btn:hover {
    color: #ab47bc; /* Morado más oscuro */
}

.header h1 {
    text-align: center;
    color: #ba68c8; /* Morado pastel vibrante para el título principal */
    margin: 0;
    font-size: 2em;
    font-weight: 600;
}

/* Contenedor principal sin display grid, solo max-width y sombra */
.formulario-container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* !!! CAMBIO CRUCIAL: Aplicamos el grid directamente al formulario !!! */
#agendar-cita-form {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Dos columnas */
    gap: 25px;
}
/* ---------------------------------------------------------------- */

/* Secciones del formulario */
.seccion-form {
    padding: 20px;
    border: 1px solid #f8bbd0; /* Borde rosa claro */
    border-radius: 8px;
}

h2 {
    color: #f48fb1; /* Rosa pastel intenso */
    text-align: left;
    margin-top: 0;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8bbd0; /* Borde rosa consistente */
    font-size: 1.4em;
}

/* Sección de servicios/comida destacados */
.detalle-servicio {
    background-color: #f3e5f5; /* Morado pastel claro (fondo de filtros) */
    border: 1px solid #e1bee7; /* Borde morado claro */
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.detalle-servicio h3 {
    color: #9c27b0; /* Morado pastel (como el h3 de producto) */
    margin-top: 0;
    font-size: 1.1em;
}

.detalle-servicio ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.detalle-servicio li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #555;
    padding: 8px 0;
    border-bottom: 1px dashed #e1bee7; /* Borde morado claro para separación */
    font-size: 0.95em;
}

.detalle-servicio li:last-child {
    border-bottom: none;
}

.detalle-servicio p {
    font-weight: bold;
    color: #333;
    margin-top: 15px;
    font-size: 1em;
}

/* Estilos de los campos del formulario */
label {
    display: block;
    margin-bottom: 6px;
    color: #555;
    font-weight: 600;
    font-size: 0.95em;
}

input[type="date"], input[type="time"], select {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #f8bbd0; /* Borde rosa */
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 1em;
    background-color: #fff; /* Fondo de campo blanco */
    transition: border-color 0.2s, box-shadow 0.2s;
}

input:focus, select:focus {
    outline: none;
    border-color: #f48fb1; /* Rosa pastel intenso al enfocar */
    box-shadow: 0 0 5px rgba(244, 143, 177, 0.5);
}

/* Botones de acción */
.btn-action {
    display: block;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1em;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    margin-top: 15px;
    transition: background-color 0.3s ease;
    color: white;
}

/* Botón principal de Agendar Cita */
button[type="submit"] {
    background-color: #f48fb1; /* Rosa principal */
    grid-column: 1 / 3; /* Ocupa ambas columnas */
    margin-top: 25px;
}

button[type="submit"]:hover {
    background-color: #f06292; /* Rosa un poco más oscuro */
}

/* Botones secundarios (Cafetería, Catálogos) */
.btn-cafeteria, .btn-catalogo {
    background-color: #ba68c8; /* Morado pastel vibrante */
}

.btn-cafeteria:hover, .btn-catalogo:hover {
    background-color: #ab47bc; /* Morado más oscuro */
}

/* Ajuste para selector y botón de agregar servicios */
#selectorServicios {
    margin-bottom: 0; /* Para juntarlo con el botón de cafetería/catálogo */
}

/* Media Query para una sola columna en móviles */
@media (max-width: 768px) {
    #agendar-cita-form {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    button[type="submit"] {
        grid-column: 1 / 2; /* Vuelve a ocupar una sola columna */
    }
}

/* Estilos del pie de página */
footer {
    width: 100%;
    text-align: center;
    padding: 1rem;
    background-color: #f3e5f5; /* Morado pastel claro para el footer */
    color: #555;
    border-top: 1px solid #e1bee7; /* Borde morado */
    font-size: 0.8rem;
    margin-top: 20px;
}

/* MODAL - Aseguramos que la "X" del botón de eliminar no use el estilo de enlace */
.eliminar-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: #9c27b0; /* Morado pastel oscuro */
    font-size: 1.2em;
    margin-left: 10px;
    padding: 0;
    line-height: 1; /* Para centrar la "X" */
}

.eliminar-btn:hover {
    color: #ba68c8; /* Morado pastel vibrante al pasar el ratón */
}

/* Estilos del modal */
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 100px; }
.modal-content {
    background-color: #fff;
    margin: auto;
    padding: 30px;
    border: none;
    width: 80%;
    max-width: 400px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}
.modal-content h2 {
    margin-top: 0;
    color: #f48fb1; /* Rosa pastel intenso */
    font-size: 1.8em;
    border-bottom: none;
    padding-bottom: 0;
}
.modal-content p { font-size: 1.1em; color: #555; margin-bottom: 25px;}
</style>
</head>
<body>

<div class="header">
    <a href="javascript:history.back()" class="volver-btn" title="Volver">&#8592;</a>
    <header>
        <h1>AGENDAR CITA</h1>
    </header>
</div>

<main class="formulario-container">
    
    <form action="../../../../../controller/cita.controller.php" method="POST" id="agendar-cita-form">
        <input type="hidden" name="usuarioId" value="<?php echo htmlspecialchars($usuarioId ?? ''); ?>">
        <input type="hidden" name="serviciosData" id="serviciosData" value='<?php echo htmlspecialchars(json_encode($servicios), ENT_QUOTES, 'UTF-8'); ?>'>
        <input type="hidden" id="comida" name="comida" value="<?php echo htmlspecialchars($pedido_comida); ?>">

        <div class="seccion-form">
            <h2>📝 Tu Pedido</h2>
            
            <div class="detalle-servicio">
                <h3>Servicios Seleccionados</h3>
                <ul id="listaServicios">
                <?php
                $total = 0;
                // Validamos que $servicios sea un array antes de recorrerlo
                if (is_array($servicios) && !empty($servicios)) {
                    foreach ($servicios as $index => $servicio) {
                        echo "<li style='display: flex; justify-content: space-between; align-items: center;'>";
                        echo "<span>" . htmlspecialchars($servicio['nombre']) . " - $" . number_format(htmlspecialchars($servicio['precio']), 0, ',', '.') . "</span>";
                        // Botón de eliminar con el estilo de la clase .eliminar-btn
                        echo '<button type="button" onclick="eliminarServicio(' . $index . ')" title="Eliminar servicio" class="eliminar-btn">&times;</button>';
                        echo "</li>";
                        $total += $servicio['precio'];
                    }
                } else {
                    echo '<li><p style="margin: 0; color: #555;">Ningún servicio seleccionado. ¡Agrega uno!</p></li>';
                }
                ?>
                </ul>
                <p><strong>Total Servicios: </strong> $<span id="totalPrecio"><?php echo number_format($total, 0, ',', '.'); ?></span></p>
            </div>
            
            <label for="selectorServicios">Agregar/Modificar Servicios:</label>
            <select id="selectorServicios" onchange="redirigirCatalogo(this.value, '<?php echo urlencode(json_encode($servicios)); ?>')" class="btn-catalogo">
                <option value="" selected disabled>Selecciona una categoría...</option>
                <option value="catalogodepilacion.html">Depilación</option>
                <option value="catalogomaquillaje.html">Maquillaje</option>
                <option value="Catpelo.html">Cabello</option>
                <option value="catpestañas.html">Pestañas</option>
                <option value="catuñas.html">Uñas</option>
                <option value="Catalogoproductos.html">Productos</option>
            </select>
            
            <label for="comida" style="margin-top: 20px;">Cafetería (Opcional):</label>
            <a href="../catalogocafeteria.html?origen=agendarCita" class="btn-action btn-cafeteria" style="margin-bottom: 20px;">
                <i class="fas fa-mug-hot"></i> Añadir Pedido de Cafetería
            </a>

            <div class="detalle-servicio">
                <h3>Pedido de Cafetería Actual</h3>
                <ul id="listaComida" style="list-style: none; padding: 0;">
                    </ul>
            </div>
            
        </div>

        <div class="seccion-form">
            <h2>📅 Detalles de la Cita</h2>
            
            <label for="fecha"><i class="far fa-calendar-alt"></i> Fecha de la Cita:</label>
            <input type="date" id="fecha" name="fecha" required>

            <label for="hora"><i class="far fa-clock"></i> Hora de la Cita:</label>
            <input type="time" id="hora" name="hora" required>

            <h2 style="margin-top: 30px;">💳 Pago</h2>
            <label for="metodo_pago"><i class="fas fa-credit-card"></i> Método de Pago:</label>
            <select id="metodo_pago" name="metodo_pago" required>
                <option value="" disabled selected>Selecciona un método</option>
                <option value="efectivo">Efectivo</option>
                <option value="tarjeta">Tarjeta (Crédito/Débito)</option>
                <option value="transferencia">Transferencia (Nequi/Daviplata)</option>
            </select>

            <div style="margin-top: 40px; text-align: center; color: #777;">
                <i class="fas fa-info-circle"></i>
                <p style="font-size: 0.9em; margin: 5px 0;">Tu cita se confirmará al completar el proceso.</p>
            </div>
        </div>
        
        <button type="submit" class="btn-action">
            <i class="fas fa-check-circle"></i> AGENDAR CITA
        </button>
        
    </form>
</main>

<footer>
    <p>&copy; 2024-2025 Salón de Belleza. Todos los derechos reservados.</p>
</footer>

<div id="statusModal" class="modal">
    <div class="modal-content">
        <h2 id="modalTitle"></h2>
        <p id="modalMessage"></p>
        
        <a id="modalCloseButton" href="../../cliente.html" class="btn-action" style="background-color: #ff69b4; width: 80%; margin: 0 auto; display: block;">
            Ir al Menú Principal <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<script>
    // --- LÓGICA DE SERVICIOS (Igual a la original, solo se adaptó el botón) ---
    window.redirigirCatalogo = function(catalogo, serviciosJsonUrlEncoded) {
        if (catalogo) {
            window.location.href = `../${catalogo}?servicios=${serviciosJsonUrlEncoded}`;
        }
    };
    
    window.eliminarServicio = function(index) {
        if (confirm('¿Estás seguro de que quieres eliminar este servicio?')) {
            const serviciosDataElement = document.getElementById('serviciosData');
            let serviciosArray = JSON.parse(serviciosDataElement.value);
            
            serviciosArray.splice(index, 1);
            
            const serviciosJSON = JSON.stringify(serviciosArray);
            
            // Redirigimos a la misma página para actualizar la sesión y el display
            window.location.href = `agendar_cita.php?servicios=${encodeURIComponent(serviciosJSON)}`;
        }
    };

    // --- Lógica para el manejo de Comida ---
    document.addEventListener('DOMContentLoaded', () => {
        const inputComida = document.getElementById('comida');
        const listaComidaElement = document.getElementById('listaComida');
        const form = document.getElementById('agendar-cita-form');
        const statusModal = document.getElementById('statusModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');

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
                listaComidaElement.innerHTML = '<li><p style="margin: 0; color: #777;">Aún no has agregado nada.</p></li>';
                inputComida.value = 'Ninguno';
                return;
            }

            pedidoArray.forEach((item, index) => {
                const li = document.createElement('li');
                li.style.display = 'flex';
                li.style.justifyContent = 'space-between';
                li.style.alignItems = 'center';
                
                const itemText = document.createElement('span');
                itemText.textContent = item;

                // Botón de eliminar con icono de basurero
                const deleteButton = document.createElement('button');
                deleteButton.title = 'Eliminar ítem de comida'; 
                deleteButton.classList.add('eliminar-btn'); // Reusamos el estilo del botón eliminar

                deleteButton.innerHTML = `
                <i class="fas fa-trash-alt" style="color: #d81b60;"></i>
                `;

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
            if(confirm('¿Deseas eliminar este ítem de comida?')) {
                pedidoArray.splice(index, 1);
                renderListaComida();
            }
        };

        // --- Inicialización ---
        pedidoArray = parsePedido(inputComida.value);
        renderListaComida();

        // --- Manejo del Submit y Modal (Redirección al cliente.html) ---
        form.addEventListener('submit', (e) => {
            e.preventDefault(); 
            
            // Simulación de respuesta exitosa
            modalTitle.textContent = '¡Cita Agendada! 🎉';
            modalMessage.textContent = 'Tu cita se registró con éxito. Te esperamos en la fecha y hora seleccionada.'; 
            statusModal.style.display = 'block';
            
            // NOTA: En un entorno real, aquí se haría un 'fetch' o 'AJAX' para enviar el formulario al servidor.
        });

        // Evento para cerrar el modal si hacen clic fuera (y redirigir)
        window.addEventListener('click', (e) => {
            if (e.target === statusModal) {
                // Redirige al menú principal del cliente
                window.location.href = '../../cliente.html'; 
            }
        });
    });
</script>

</body>
</html>
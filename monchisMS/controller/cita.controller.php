<?php

require_once(dirname(__DIR__) . '/model/cita.modelo.php');

// Define que la respuesta será en formato JSON
header('Content-Type: application/json');

// Si no se reciben los datos por POST, termina la ejecución
if (!isset($_POST['agendarCita'])) {
    echo json_encode(['success' => false, 'message' => 'Método de solicitud no válido.']);
    exit();
}

$response = [];

try {
    // 1. Recibe los datos del formulario.
    $cod_cli = $_POST['usuarioId']; 
    
    // Decodifica la información de los servicios. Si no existe o falla, se convierte en un array vacío.
    $serviciosData = isset($_POST['serviciosData']) ? json_decode($_POST['serviciosData'], true) : [];
    
    $fec_cita = $_POST['fecha'];
    $hor_cita = $_POST['hora'];
    $comida = $_POST['comida'];
    $metodo_pago = $_POST['metodo_pago'];
    
    // Validar que la lista de servicios no esté vacía. Esta es la validación clave.
    if (!is_array($serviciosData) || empty($serviciosData)) {
        echo json_encode(['success' => false, 'message' => 'Debe seleccionar al menos un servicio para agendar una cita.']);
        exit();
    }
    
    // Calcula el total de la cita sumando los precios de todos los servicios
    $total = 0;
    foreach ($serviciosData as $servicio) {
        $total += $servicio['precio'];
    }

    // 2. Crea una instancia del modelo.
    $citaModelo = new CitaModelo();

    // 3. Verifica la disponibilidad de la cita antes de agendar.
    if ($citaModelo->verificarDisponibilidadCita($fec_cita, $hor_cita)) {
        // La cita no está disponible. Prepara la respuesta de error.
        $response = ['success' => false, 'message' => 'No hay disponibilidad de cita. Por favor, intente de nuevo.'];
    } else {
        // Agendar la cita principal y obtener el ID de la nueva cita
        $nuevaCitaId = $citaModelo->agendarCita($cod_cli, $serviciosData[0]['id'], $fec_cita, $hor_cita, $comida, $total, $metodo_pago);
        
        if ($nuevaCitaId) {
            // Si la cita principal se agendó con éxito, agendar los servicios adicionales
            if (count($serviciosData) > 1) {
                // Iterar sobre los servicios restantes (desde el segundo elemento)
                for ($i = 1; $i < count($serviciosData); $i++) {
                    $servicioId = $serviciosData[$i]['id'];
                    $citaModelo->agendarServicioAdicional($nuevaCitaId, $servicioId);
                }
            }
            $response = ['success' => true, 'message' => 'Cita agendada con éxito.'];
        } else {
            // Si el agendamiento falla por alguna razón.
            $response = ['success' => false, 'message' => 'Hubo un error al agendar la cita.'];
        }
    }

} catch (Exception $e) {
    // En caso de un error inesperado, prepara la respuesta de error.
    $response = ['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()];
}

// 4. Devuelve la respuesta final en formato JSON.
echo json_encode($response);
exit();
?>
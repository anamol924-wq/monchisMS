
<?php
// Incluye el archivo de conexión que has proporcionado
require_once __DIR__ . '/../controller/funcion.php'; 

class CitaModelo {
    private $db;

    public function __construct() {
        // Usa tu función conectarBD() para obtener la conexión
        $this->db = conectarBD();
    }

    // Función para agendar una nueva cita
    public function agendarCita($cod_cli, $cod_ser, $fec_cita, $hor_cita, $comida, $total, $metodo_pago) {
        try {
            // El estado por defecto es 'Pendiente' (cod_est_cita = 1)
            $sql = "INSERT INTO cita (cod_cli, fec_cita, hor_cita, cod_est_cita, cod_ser, comida, total, Cod_usu) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            
            $cod_est_cita = 1; // ID de 'Pendiente' según tu tabla estado_cita
            $Cod_usu = 1; // ID del empleado, asumiendo un ID fijo por ahora

            $stmt->bind_param("issisdsi", $cod_cli, $fec_cita, $hor_cita, $cod_est_cita, $cod_ser, $comida, $total, $Cod_usu);

            $stmt->execute();
            
            return $stmt->affected_rows > 0;
        } catch (Exception $e) {
            error_log("Error al agendar la cita: " . $e->getMessage());
            return false;
        } finally {
            if (isset($stmt)) {
                $stmt->close();
            }
        }
    }

    // Método para verificar la disponibilidad de la cita
    public function verificarDisponibilidadCita($fec_cita, $hor_cita) {
        try {
            $sql = "SELECT COUNT(*) FROM cita WHERE fec_cita = ? AND hor_cita = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ss", $fec_cita, $hor_cita);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_row();
            return $row[0] > 0;
        } catch (Exception $e) {
            error_log("Error al verificar disponibilidad: " . $e->getMessage());
            return false;
        } finally {
            if (isset($stmt)) {
                $stmt->close();
            }
        }
    }
}
?>
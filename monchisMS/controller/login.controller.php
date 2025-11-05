<?php
session_start();
require_once "../model/Autenticacion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST['email'];
    $contraseña = $_POST['password'];

    $usuario = Autenticacion::iniciarSesion($correo, $contraseña);

    if ($usuario) {
        // Verificar el estado del usuario
        $ESTADO_ACTIVO = 1; // ID para el estado 'Activo' en tu tabla 'estado'
        $ESTADO_INACTIVO = 2; // ID para el estado 'Inactivo' en tu tabla 'estado'

        if ($usuario['cod_est'] == $ESTADO_ACTIVO) {
            $_SESSION['usuario_id'] = $usuario['Cod_usu'];
            $_SESSION['usuario_nombre'] = $usuario['Nom_usu'];
            $_SESSION['usuario_rol'] = $usuario['cod_rol'];
            $_SESSION['usuario_estado'] = $usuario['cod_est']; // Guardar también el estado en la sesión

            // Redirigir según el rol del usuario
            switch ($_SESSION['usuario_rol']) {
                case 1: // administrador
                    header("Location: ../view/menus/admin/admin.html");
                    break;
                case 2: // gestor de citas
                    header("Location: ../view/menus/GestorCitas.html");
                    break;
                case 3: // estilista
                    header("Location: ../view/menus/Estilista.html");
                    break;
                case 4: // cocinera
                    header("Location: ../view/menus/Cocinera.html");
                    break;
                case 5: // cliente
                    // ¡CAMBIO AQUÍ! Redirige a la nueva página de cuenta.php
                    header("Location: ../view/menus/cliente/cliente.html");
                    break;
                default:
                    // Si el rol no coincide con ninguno, redirigir a una página de error o al inicio de sesión
                    header("Location: ../view/iniciarseción.html?error=rol_desconocido");
                    break;
            }
            exit();
        } else {
            // La cuenta no está activa
            header("Location: ../view/iniciarseción.html?error=cuenta_inactiva");
            exit();
        }
    } else {
        // Credenciales incorrectas (usuario no encontrado o contraseña incorrecta)
        header("Location: ../view/iniciarseción.html?error=credenciales_invalidas");
        exit();
    }
} else {
    // Si se intenta acceder directamente al controlador sin POST
    header("Location: ../view/iniciarseción.html");
    exit();
}
?>
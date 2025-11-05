<?php
require_once "../model/Usuario.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $contraseña = $_POST['contraseña']; // Recibimos la contraseña del formulario
    $tipo_usuario = $_POST['user-type']; // Recibimos el tipo de usuario seleccionado

    // Aquí podrías agregar validaciones más robustas

    if (Usuario::verificarCorreo($correo)) {
        // El correo ya existe, podrías redirigir con un mensaje de error
        header("Location: ../../registrarse.html?error=correo_existe");
        exit();
    }

    // Asignar el ID del rol basado en el tipo de usuario seleccionado
    $rol_id = null;
    switch ($tipo_usuario) {
        case 'cliente':
            $rol_id = 1; // ID del rol para cliente
            break;
        case 'administrador':
            $rol_id = 2; // ID del rol para administrador
            break;
        case 'estilista':
            $rol_id = 3; // ID del rol para estilista
            break;
        case 'gestordecitas':
            $rol_id = 4; // ID del rol para gestor de citas
            break;
        case 'cosinera':
            $rol_id = 5; // ID del rol para cocinera
            break;
        default:
            // Si no se selecciona un tipo de usuario válido, podrías asignar un rol por defecto o mostrar un error
            $rol_id = 5;
            break;
    }

    $estado_defecto = 1; // Definimos el estado por defecto como 'activo' (asumiendo que su cod_est es 1)

    if ($rol_id !== null && Usuario::registrar($nombre, $apellido, $telefono, $correo, $direccion, $rol_id, $contraseña, $estado_defecto)) {
        // Registro exitoso, podrías redirigir a la página de inicio de sesión
        header("Location: ../view/iniciarseción.html?registro_exitoso");
        exit();
    } else {
        // Error en el registro, podrías redirigir con un mensaje de error
        header("Location: ../../registrarse.html?error=registro_fallido");
        exit();
    }
}
?>
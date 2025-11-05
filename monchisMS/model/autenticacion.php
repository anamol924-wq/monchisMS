<?php

// La ruta relativa desde 'model/autenticacion.php' a 'controller/funcion.php'
// Es necesario subir un nivel (..) para salir de 'model/', luego entrar en 'controller/'
require_once __DIR__ . '/../controller/funcion.php'; // Uso __DIR__ para más robustez aquí también

class Autenticacion {
    /**
     * Intenta iniciar sesión un usuario.
     * @param string $correo El correo electrónico del usuario.
     * @param string $contraseña La contraseña del usuario.
     * @return array|null Un array asociativo con los datos del usuario si el login es exitoso y está activo,
     * o null si las credenciales son incorrectas.
     */
    public static function iniciarSesion($correo, $contraseña) {
        $conexion = conectarBD();
        // Incluimos cod_est para que el controlador pueda verificar el estado
        // ¡IMPORTANTE! Esta consulta compara la contraseña en texto plano.
        // Se recomienda encarecidamente usar contraseñas hasheadas y password_verify() en producción.
        $stmt = $conexion->prepare("SELECT Cod_usu, Nom_usu, cod_rol, cod_est FROM usuario WHERE Cor_usu = ? AND con_usu = ?");
        $stmt->bind_param("ss", $correo, $contraseña);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc(); 

        $stmt->close();
        $conexion->close();

        return $usuario; 
    }

    /**
     * Obtiene todos los detalles de un usuario por su ID, incluyendo el nombre del rol y el nombre del estado.
     * @param int $id El ID del usuario.
     * @return array|null Un array asociativo con los datos completos del usuario o null si no se encuentra.
     */
    public static function obtenerUsuarioPorId($id) {
        $conexion = conectarBD(); // Usa tu función de conexión existente
        
        $sql = "SELECT u.Cod_usu, u.Nom_usu, u.Ape_usu, u.Tel_usu, u.Cor_usu, u.Dir_usu, r.nom_rol, e.nom_est
                FROM usuario u
                JOIN rol r ON u.cod_rol = r.cod_rol
                JOIN estado e ON u.cod_est = e.cod_est
                WHERE u.Cod_usu = ?";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id); // 'i' para entero
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario_info = $result->fetch_assoc();
        
        $stmt->close();
        $conexion->close();
        
        return $usuario_info;
    }
}
?>
<?php
require_once "../controller/funcion.php";

class Usuario {

    public static function registrar($nombre, $apellido, $telefono, $correo, $direccion, $rol, $contraseña, $estado = 1) {
        $conexion = conectarBD();
        $sql = "INSERT INTO usuario (Nom_usu, Ape_usu, Tel_usu, Cor_usu, Dir_usu, cod_rol, con_usu, cod_est) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssisi", $nombre, $apellido, $telefono, $correo, $direccion, $rol, $contraseña, $estado);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function verificarCorreo($correo) {
        $conexion = conectarBD();
        $sql = "SELECT * FROM usuario WHERE Cor_usu = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $usuario;
    }
}
?>
<?php
function conectarBD() {
    $host = "localhost";
    $usuario = "root";
    $contrasena = "";
    $baseDatos = "monchisMS";

    $conn = new mysqli($host, $usuario, $contrasena, $baseDatos);

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    return $conn;
}
?>
<?php
session_start();
require_once "../../../../model/usuario.modelo.php";
require_once "../../../../controller/funcion.php";

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green; text-align: center;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red; text-align: center;'>".$_GET['error']."</p>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <style>
        html, body {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: start;
            align-items: center;
            margin: 0;
            background-color: #f7f7f7;
        }
        body::before {
            content: '';
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: url("https://cdn.palbincdn.com/users/10961/images/11-1592995870.jpg");
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            opacity: 0.2;
            z-index: -1;
        }
        .container {
            width: 90%;
            max-width: 600px;
            padding: 25px;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        h2 {
            text-align: center;
            color: #610B5E;
            margin-bottom: 25px;
        }
        label {
            display: block;
            font-size: 15px;
            color: #333;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #fafafa;
        }
        .btn-primary {
            background-color: #6f42c1;
            padding: 10px 20px;
            font-size: 14px;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }
        .btn-primary:hover {
            background-color: #5a2d93;
        }
        small {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: -15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Agregar Nuevo Usuario</h2>
    <form method="POST" action="../../../../controller/usuario.controlador.php">
        <input type="hidden" name="accion" value="agregar">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="Nom_usu" placeholder="Nombre" required>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="Ape_usu" placeholder="Apellido" required>

        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="Tel_usu" placeholder="Teléfono">

        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="Cor_usu" placeholder="Correo electrónico" required>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="Dir_usu" placeholder="Dirección">

        <label for="rol">Rol:</label>
        <select id="rol" name="cod_rol" required>
            <option value="">Seleccione un rol</option>
            <?php
            $conexion = conectarBD();
            $sqlRolesAgregar = "SELECT cod_rol, nom_rol FROM rol";
            $resultadoRolesAgregar = $conexion->query($sqlRolesAgregar);
            if ($resultadoRolesAgregar->num_rows > 0) {
                while ($filaRolAgregar = $resultadoRolesAgregar->fetch_assoc()) {
                    echo '<option value="' . htmlspecialchars($filaRolAgregar['cod_rol']) . '">' . htmlspecialchars($filaRolAgregar['nom_rol']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <label for="estado">Estado:</label>
        <select id="estado" name="cod_est" required>
            <option value="">Seleccione estado</option>
            <?php
            $conexion = conectarBD();
            $sqlEstadosAgregar = "SELECT cod_est, nom_est FROM estado ORDER BY nom_est ASC";
            $resultadoEstadosAgregar = $conexion->query($sqlEstadosAgregar);
            if ($resultadoEstadosAgregar->num_rows > 0) {
                while ($filaEstadoAgregar = $resultadoEstadosAgregar->fetch_assoc()) {
                    echo '<option value="' . htmlspecialchars($filaEstadoAgregar['cod_est']) . '">' . htmlspecialchars($filaEstadoAgregar['nom_est']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="con_usu" placeholder="Contraseña" required>
        <small>Máximo 30 caracteres.</small>
<form method="POST" action="../../../../controller/usuario.controlador.php">
    <button type="submit" class="btn btn-primary">Agregar Usuario</button>
</form>
</div>

</body>
</html>
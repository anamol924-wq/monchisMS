<?php
session_start();
require_once "../../../../model/usuario.modelo.php";
require_once "../../../../controller/funcion.php";

$usuario_a_editar = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_editar = $_GET['id'];
    $usuario_a_editar = Usuario::obtenerPorId($id_editar);

    if (!$usuario_a_editar) {
        header("Location: listar_usuarios.php?error=Usuario no encontrado para editar.");
        exit;
    }
} else {
    header("Location: listar_usuarios.php?error=ID de usuario no válido.");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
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
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            margin: 5px 0;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-primary {
            background-color: #6f42c1;
        }
        .btn-primary:hover {
            background-color: #5a2d93;
        }
        .btn-cancel {
            background-color: #6c757d;
        }
        .btn-cancel:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Usuario</h2>
    <form id="formEditarUsuario" class="edit-form" method="POST" action="../../../../controller/usuario.controlador.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="Cod_usu" value="<?php echo htmlspecialchars($usuario_a_editar['Cod_usu']); ?>">

        <label for="nombre_editar">Nombre:</label>
        <input type="text" id="nombre_editar" name="Nom_usu" placeholder="Nombre" required value="<?php echo htmlspecialchars($usuario_a_editar['Nom_usu']); ?>">

        <label for="apellido_editar">Apellido:</label>
        <input type="text" id="apellido_editar" name="Ape_usu" placeholder="Apellido" required value="<?php echo htmlspecialchars($usuario_a_editar['Ape_usu']); ?>">

        <label for="telefono_editar">Teléfono:</label>
        <input type="text" id="telefono_editar" name="Tel_usu" placeholder="Teléfono" value="<?php echo htmlspecialchars($usuario_a_editar['Tel_usu'] ?? ''); ?>">

        <label for="correo_editar">Correo electrónico:</label>
        <input type="email" id="correo_editar" name="Cor_usu" placeholder="Correo electrónico" required value="<?php echo htmlspecialchars($usuario_a_editar['Cor_usu']); ?>">

        <label for="direccion_editar">Dirección:</label>
        <input type="text" id="direccion_editar" name="Dir_usu" placeholder="Dirección" value="<?php echo htmlspecialchars($usuario_a_editar['Dir_usu'] ?? ''); ?>">

        <label for="rol_editar">Rol:</label>
        <select id="rol_editar" name="cod_rol" required>
            <option value="">Seleccione un rol</option>
            <?php
            $conexion = conectarBD();
            $sqlRolesEditar = "SELECT cod_rol, nom_rol FROM rol ORDER BY nom_rol ASC";
            $resultadoRolesEditar = $conexion->query($sqlRolesEditar);
            if ($resultadoRolesEditar->num_rows > 0) {
                while ($filaRolEditar = $resultadoRolesEditar->fetch_assoc()) {
                    $selectedRol = (isset($usuario_a_editar['cod_rol']) && $usuario_a_editar['cod_rol'] == $filaRolEditar['cod_rol']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($filaRolEditar['cod_rol']) . '" ' . $selectedRol . '>' . htmlspecialchars($filaRolEditar['nom_rol']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <label for="estado_editar">Estado:</label>
        <select id="estado_editar" name="cod_est" required>
            <option value="">Seleccione estado</option>
            <?php
            $conexion = conectarBD();
            $sqlEstadosEditar = "SELECT cod_est, nom_est FROM estado ORDER BY nom_est ASC";
            $resultadoEstadosEditar = $conexion->query($sqlEstadosEditar);
            if ($resultadoEstadosEditar->num_rows > 0) {
                while ($filaEstadoEditar = $resultadoEstadosEditar->fetch_assoc()) {
                    $selectedEstado = (isset($usuario_a_editar['cod_est']) && $usuario_a_editar['cod_est'] == $filaEstadoEditar['cod_est']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($filaEstadoEditar['cod_est']) . '" ' . $selectedEstado . '>' . htmlspecialchars($filaEstadoEditar['nom_est']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <label for="contrasena_editar">Nueva Contraseña (opcional):</label>
        <input type="password" id="contrasena_editar" name="con_usu" placeholder="Nueva Contraseña (opcional)">
        <small>Máximo 30 caracteres. Dejar en blanco para no cambiar.</small>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="listar_usuarios.php" class="btn btn-cancel">Cancelar</a>
    </form>
</div>

</body>
</html>
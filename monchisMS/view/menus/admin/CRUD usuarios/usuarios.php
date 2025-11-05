<?php
session_start();

// Rutas desde la vista (usuarios.php)
require_once "../../../../model/usuario.modelo.php";
// Eliminado: require_once "../../../../model/estado.modelo.php"; // Ya no se requiere
require_once "../../../../controller/funcion.php"; // Asegúrate de que esta ruta sea correcta

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$roles_filtrados = isset($_GET['roles']) && is_array($_GET['roles']) ? $_GET['roles'] : [];

$usuarios = Usuario::listar($busqueda, $roles_filtrados);

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green; text-align: center;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red; text-align: center;'>".$_GET['error']."</p>";
}

$usuario_a_editar = null;
$mostrar_editar = false; // Inicializar a false por defecto

if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $usuario_a_editar = Usuario::obtenerPorId($id_editar);

    if (!$usuario_a_editar) {
        echo "<p style='color: red; text-align: center;'>Usuario no encontrado para editar.</p>";
    } else {
        $mostrar_editar = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <style>
        /* Tu CSS actual va aquí. No hay cambios CSS necesarios. */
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

        .title {
            text-align: center;
            margin: 30px 0 10px;
        }
        .title h1 {
            font-family: 'Adorable', cursive;
            color: #610B5E;
            font-size: 3.2em;
            text-shadow: 1px 1px 2px #ccc;
        }

        .container {
            width: 90%;
            max-width: 1000px;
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

        small {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: -15px;
            margin-bottom: 15px;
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

        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #b02a37;
        }

        .text-center {
            text-align: center;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px 14px;
            border: 1px solid #e0e0e0;
            text-align: center;
        }

        table th {
            background-color: #f0e5f9;
            color: #610B5E;
            font-weight: 600;
        }

        .edit-form {
            margin-top: 25px;
            padding: 20px;
            border-radius: 10px;
            background-color: #f5f5f5;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05);
        }

        input[type="checkbox"] {
            margin-right: 8px;
        }

        form {
            width: 100%;
        }

        form .btn {
            margin-top: 10px;
        }

        form[action="usuarios.php"] {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        form[action="usuarios.php"] input[type="text"] {
            max-width: 300px;
        }

        form[action="usuarios.php"] label {
            font-size: 14px;
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
        }

        form[action="usuarios.php"] input[type="checkbox"] {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="title">
    <h1>Gestión de Usuarios</h1>
</div>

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
            // Obtener estados para el formulario de agregar directamente de la BD
            $conexion = conectarBD(); // Asegúrate de que conectarBD() está disponible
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

        <button type="submit" class="btn btn-primary">Agregar Usuario</button>
    </form>

    <?php if ($mostrar_editar): ?>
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
                // Obtener roles para el formulario de edición directamente de la BD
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
                // Obtener estados para el formulario de edición directamente de la BD
                $conexion = conectarBD();
                $sqlEstadosEditar = "SELECT cod_est, nom_est FROM estado ORDER BY nom_est ASC";
                $resultadoEstadosEditar = $conexion->query($sqlEstadosEditar);
                if ($resultadoEstadosEditar->num_rows > 0) {
                    while ($filaEstadoEditar = $resultadoEstadosEditar->fetch_assoc()) {
                        // Asegúrate de que $usuario_a_editar['cod_est'] es numérico para la comparación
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
            <button type="button" onclick="window.location.href='usuarios.php'" class="btn">Cancelar</button>
        </form>
    <?php endif; ?>

    <div style="margin-top: 20px;">
    <form method="GET" action="usuarios.php" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px;">
        <input type="text" name="busqueda" placeholder="Buscar por nombre, apellido o correo" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; flex: 1; min-width: 200px;">

        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <label style="margin: 0; color: #610B5E;">Filtrar por Rol:</label>
            <?php
            // Obtener roles para el filtro directamente de la BD
            $conexion = conectarBD();
            $sqlRolesFiltrar = "SELECT cod_rol, nom_rol FROM rol";
            $resultadoRolesFiltrar = $conexion->query($sqlRolesFiltrar);
            if ($resultadoRolesFiltrar->num_rows > 0) {
                while ($filaRolFiltrar = $resultadoRolesFiltrar->fetch_assoc()) {
                    $checked = (isset($_GET['roles']) && in_array($filaRolFiltrar['cod_rol'], $_GET['roles'])) ? 'checked' : '';
                    echo '<label style="font-size: 14px; color: #333;"><input type="checkbox" name="roles[]" value="' . htmlspecialchars($filaRolFiltrar['cod_rol']) . '" ' . $checked . '> ' . htmlspecialchars($filaRolFiltrar['nom_rol']) . '</label>';
                }
            }
            $conexion->close();
            ?>
        </div>

        <button type="submit" class="btn btn-primary">Buscar / Filtrar</button>
    </form>
    </div>


    <h2 style="margin-top: 30px;">Lista de Usuarios</h2>
    <?php if (!empty($usuarios)): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['Nom_usu']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['Ape_usu']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['Tel_usu'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($usuario['Cor_usu']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['Dir_usu'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($usuario['nom_rol']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['nom_est']); ?></td>
                        <td class="text-center">
                            <a href="usuarios.php?editar=<?php echo $usuario['Cod_usu']; ?>" class="btn btn-primary">Editar</a>
                            <form method="POST" action="../../../../controller/usuario.controlador.php" style="display: inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="Cod_usu" value="<?php echo $usuario['Cod_usu']; ?>">
                                <button type="submit" class="btn" style="background-color: #dc3545; color: white;" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No se encontraron usuarios.</p>
    <?php endif; ?>
</div>

</body>
</html>
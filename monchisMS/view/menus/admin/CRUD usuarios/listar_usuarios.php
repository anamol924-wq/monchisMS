<?php
session_start();
require_once "../../../../model/usuario.modelo.php";
require_once "../../../../controller/funcion.php";

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$roles_filtrados = isset($_GET['roles']) && is_array($_GET['roles']) ? $_GET['roles'] : [];

$usuarios = Usuario::listar($busqueda, $roles_filtrados);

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
    <title>Lista de Usuarios</title>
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
            max-width: 1200px;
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
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div style="margin-top: 20px;">
        <form method="GET" action="listar_usuarios.php" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px;">
            <input type="text" name="busqueda" placeholder="Buscar por nombre, apellido o correo" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; flex: 1; min-width: 200px;">
            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                <label style="margin: 0; color: #610B5E;">Filtrar por Rol:</label>
                <?php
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
            <a href="agregar_usuario.php" class="btn btn-primary">Agregar Usuario</a>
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
                            <a href="editar_usuario.php?id=<?php echo $usuario['Cod_usu']; ?>" class="btn btn-primary">Editar</a>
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
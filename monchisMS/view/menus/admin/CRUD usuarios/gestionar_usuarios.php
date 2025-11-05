<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - V & Y Salón de Belleza</title>
    <link rel="stylesheet" href="../admin/css administrador/estprincipalatministrador.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .gestion-container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .gestion-nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .gestion-nav a {
            padding: 12px 25px;
            background-color: #610B5E;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .gestion-nav a:hover {
            background-color: #4c084a;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">V & Y Salón de Belleza</div>
        <ul>
            <li><a href="#"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li class="active"><a href="gestionar_usuarios.php"><i class="fas fa-users-cog"></i> Gestionar Usuarios</a></li>
            <li><a href="../admin/CRUD productos/gestionar productos.html"><i class="fas fa-spa"></i> Gestión de Productos</a></li>
            <li><a href="finanzas.html"><i class="fas fa-calendar-alt"></i> Agenda de Citas</a></li>
            <li><a href="usuarios.html"><i class="fas fa-history"></i> Historial de Cambios</a></li>
            <li><a href="opinion.html"><i class="fas fa-dollar-sign"></i> Control Financiero</a></li>
            <li><a href="empleados.html"><i class="fas fa-users"></i> Gestión de Empleados</a></li>
            <li><a href="servicios.html"><i class="fas fa-cut"></i> Gestión de Servicios</a></li>
            <li><a href="reportes.html"><i class="fas fa-file-invoice-dollar"></i> Generar Reportes</a></li>
            <li><a href="../../iniciarseción.html"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="dashboard-title">Panel de Administración</div>
            <div class="user-actions">
                <a href="#"><i class="fas fa-user-circle"></i> Admin</a>
                <a href="../../iniciarseción.html"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
        </div>

        <div class="gestion-container">
            <div class="gestion-nav">
                <a href="agregar_usuario.php">Agregar Nuevo Usuario</a>
                <a href="listar_usuarios.php">Ver Lista de Usuarios</a>
            </div>
        </div>

        <div class="footer">
            <target="_blank">salon de belleza and monchis</target>
        </div>
    </div>
</body>
</html>
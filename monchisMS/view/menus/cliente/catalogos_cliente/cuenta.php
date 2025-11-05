<?php
session_start();
require_once "C:/xampp/htdocs/monchisMS/model/autenticacion.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../iniciarseción.html?error=no_logueado");
    exit();
}

$user_id = $_SESSION['usuario_id'];
$user_info = Autenticacion::obtenerUsuarioPorId($user_id);

if (!$user_info) {
    session_unset();
    session_destroy();
    header("Location: ../../iniciarseción.html?error=datos_no_encontrados");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - MonchisMS</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f2eee9; /* Fondo más claro y neutral */
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start; /* Alinea al inicio para permitir scroll si es necesario */
        min-height: 100vh;
        color: #3c2c1e;
    }

    .main-wrapper {
        display: flex;
        flex-direction: row; /* Elementos lado a lado por defecto */
        gap: 20px;
        max-width: 960px; /* Ancho máximo para el contenido principal */
        width: 100%;
        margin-top: 50px; /* Espacio superior */
    }

    .sidebar {
        flex: 0 0 250px; /* Ancho fijo para la barra lateral */
        background-color: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4); /* Sombra más pronunciada */
        text-align: center;
        border: 1px solid #d9d5e0;
    }

    .content {
        flex: 1; /* El contenido toma el espacio restante */
        background-color: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4); /* Sombra más pronunciada */
        border: 1px solid #d9d5e0;
    }

    .profile-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 30px;
    }

    .profile-image-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background-color: #d9d5e0; /* Gris claro para el placeholder */
        margin-bottom: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        border: 2px solid #aba4be;
    }

    .profile-image-placeholder svg {
        width: 70px; /* Tamaño del SVG */
        height: 70px;
        fill: #8d7c86; /* Color del icono */
    }

    .profile-name {
        color: #3c2c1e; /* Color oscuro para el nombre */
        font-size: 1.8em;
        margin-top: 0;
        margin-bottom: 5px;
        font-weight: 600;
    }

    .profile-email {
        color: #555;
        font-size: 0.9em;
    }

    .account-details, .actions {
        margin-bottom: 25px;
        text-align: left;
        background-color: #f6f2e8; /* Fondo ligero para secciones */
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #d9d5e0;
    }

    .account-details h2, .actions h2 {
        color: #3c2c1e;
        margin-top: 0;
        margin-bottom: 15px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 10px;
        font-size: 1.3em;
        font-weight: 600;
    }

    .account-info-list, .actions-list {
        list-style: none;
        padding: 0;
    }

    .account-info-list li {
        padding: 10px 0;
        border-bottom: 1px dashed #d5d0e3; /* Línea discontinua suave */
        color: #555;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .account-info-list li:last-child {
        border-bottom: none;
    }

    .account-info-list strong {
        font-weight: 500;
        color: #4b3f32;
        flex: 1; /* Permite que el label ocupe espacio */
    }

    .account-info-list span {
        text-align: right;
        flex: 2; /* El valor toma más espacio */
    }

    .actions-list li {
        padding: 6px 0;
        border-bottom: 1px dashed #d5d0e3;
    }

    .actions-list li:last-child {
        border-bottom: none;
    }

    .actions-list a {
        display: block;
        color: #5a492d; /* Azul estándar para enlaces */
        text-decoration: none;
        padding: 8px 8px;
        border-radius: 6px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .actions-list a:hover {
        background-color: #d5d0e3; /* Azul claro al hover */
        color: #3c2c1e;
    }

    .btn-group {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .btn-group a {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 1em;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .back-btn {
        background-color: #8d7c86; /* Gris oscuro para "Volver" */
        color: white;
        border: none;
    }
    .back-btn:hover {
        background-color: #7a6b74;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .logout-btn {
        background-color: #5a492d; /* Rojo para "Cerrar Sesión" */
        color: white;
        border: none;
    }
    .logout-btn:hover {
        background-color: #4b3f32;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    @media (max-width: 768px) {
        .main-wrapper {
            flex-direction: column; /* Apila las secciones en pantallas pequeñas */
            margin-top: 20px;
            padding: 0 10px;
        }
        .sidebar, .content {
            width: auto;
            flex: none;
            margin-bottom: 20px;
            padding: 20px;
        }
        .profile-section {
            margin-bottom: 20px;
        }
        .btn-group {
            flex-direction: column;
            gap: 10px;
        }
        .btn-group a {
            width: 100%;
            box-sizing: border-box; /* Incluye padding y border en el width */
        }
    }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="sidebar">
            <div class="profile-section">
                <div class="profile-image-placeholder">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user_info['Nom_usu']); ?></h1>
                <p class="profile-email"><?php echo htmlspecialchars($user_info['Cor_usu']); ?></p>
            </div>

            <div class="actions">
                <h2>Acciones</h2>
                <ul class="actions-list">
                    <li><a href="#editar-perfil">Editar Perfil</a></li>
                    <li><a href="#cambiar-contrasena">Cambiar Contraseña</a></li>
                    <li><a href="#historial-pedidos">Historial de Pedidos</a></li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="account-details">
                <h2>Detalles de tu Cuenta</h2>
                <ul class="account-info-list">
                    <li>
                        <strong>Nombre Completo:</strong>
                        <span><?php echo htmlspecialchars($user_info['Nom_usu'] . ' ' . $user_info['Ape_usu']); ?></span>
                    </li>
                    <li>
                        <strong>Correo Electrónico:</strong>
                        <span><?php echo htmlspecialchars($user_info['Cor_usu']); ?></span>
                    </li>
                    <li>
                        <strong>Teléfono:</strong>
                        <span><?php echo htmlspecialchars($user_info['Tel_usu']); ?></span>
                    </li>
                    <li>
                        <strong>Dirección:</strong>
                        <span><?php echo htmlspecialchars($user_info['Dir_usu'] ? $user_info['Dir_usu'] : 'No especificada'); ?></span>
                    </li>
                    <li>
                        <strong>Tu Rol:</strong>
                        <span><?php echo htmlspecialchars($user_info['nom_rol']); ?></span>
                    </li>
                    <li>
                        <strong>Estado de la Cuenta:</strong>
                        <span><?php echo htmlspecialchars($user_info['nom_est']); ?></span>
                    </li>
                </ul>
            </div>

            <div class="btn-group">
                <a href="../Cliente.html" class="back-btn">Volver al Menú Cliente</a>
                <a href="../../../../controller/logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</body>
</html>
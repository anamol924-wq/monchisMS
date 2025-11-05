<?php
require_once "../model/usuario.modelo.php";
require_once "C:/xampp/htdocs/monchisMS/controller/funcion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $nombre = $_POST['Nom_usu'];
                $apellido = $_POST['Ape_usu'];
                $telefono = $_POST['Tel_usu'] ?? null;
                $correo = $_POST['Cor_usu'];
                $direccion = $_POST['Dir_usu'] ?? null;
                $rolCodigo = $_POST['cod_rol'];
                $contrasena = $_POST['con_usu'];
                $estadoCodigo = $_POST['cod_est'];

                if (empty($nombre) || empty($apellido) || empty($correo) || empty($rolCodigo) || empty($contrasena) || empty($estadoCodigo)) {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=campos_obligatorios_vacios");
                    exit();
                }

                if (Usuario::verificarExistencia($telefono, $correo)) {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=usuario_existente");
                } else {
                    if (Usuario::agregar($nombre, $apellido, $telefono, $correo, $direccion, $rolCodigo, $contrasena, $estadoCodigo)) {
                        header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?mensaje=usuario_agregado");
                    } else {
                        header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=agregar_usuario");
                    }
                }
                break;

            case 'editar':
                $id = $_POST['Cod_usu'];
                $nombre = $_POST['Nom_usu'];
                $apellido = $_POST['Ape_usu'];
                $telefono = $_POST['Tel_usu'] ?? null;
                $correo = $_POST['Cor_usu'];
                $direccion = $_POST['Dir_usu'] ?? null;
                $rolCodigo = $_POST['cod_rol'];

                $estadoCodigo = $_POST['cod_est'] ?? null;

                if (empty($estadoCodigo) && $estadoCodigo !== '0') {
                     header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=estado_no_seleccionado");
                     exit();
                }
                $estadoCodigo = (int)$estadoCodigo; // Asegura que sea un entero

                $contrasena = $_POST['con_usu'] !== '' ? $_POST['con_usu'] : null;

                if (Usuario::editar($id, $nombre, $apellido, $telefono, $correo, $direccion, $rolCodigo, $estadoCodigo, $contrasena)) {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?mensaje=usuario_editado");
                } else {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=editar_usuario");
                }
                break;

            case 'eliminar':
                $id = $_POST['Cod_usu'];
                if (Usuario::eliminar($id)) {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?mensaje=usuario_eliminado");
                } else {
                    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=eliminar_usuario");
                }
                break;

            default:
                header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    $id = $_GET['id'];
    $usuario = Usuario::obtenerPorId($id);
    header('Content-Type: application/json');
    echo json_encode($usuario);
    exit();
} else {
    header("Location: ../view/menus/admin/CRUD usuarios/usuarios.php");
    exit();
}
?>

<?php
// Asegúrate de que esta ruta sea correcta para tu 'funcion.php'
require_once "C:/xampp/htdocs/monchisMS/controller/funcion.php";

class Usuario {

    public static function agregar($nombre, $apellido, $telefono, $correo, $direccion, $rolCodigo, $contrasena, $estadoCodigo) {
        $conexion = conectarBD();
        $sql = "INSERT INTO usuario (Nom_usu, Ape_usu, Tel_usu, Cor_usu, Dir_usu, cod_rol, con_usu, cod_est)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssiis", $nombre, $apellido, $telefono, $correo, $direccion, $rolCodigo, $contrasena, $estadoCodigo);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function verificarExistencia($telefono, $correo) {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("SELECT Cod_usu FROM usuario WHERE Tel_usu = ? OR Cor_usu = ?");
        $stmt->bind_param("ss", $telefono, $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado->num_rows > 0;
        $stmt->close();
        $conexion->close();
        return $existe;
    }

    public static function listar($busqueda = null, $roles = []) {
        $conexion = conectarBD();
        $sql = "SELECT
                    usu.Cod_usu,
                    usu.Nom_usu,
                    usu.Ape_usu,
                    usu.Tel_usu,
                    usu.Cor_usu,
                    usu.Dir_usu,
                    rol.nom_rol,
                    est.nom_est
                FROM
                    usuario usu
                LEFT JOIN
                    rol ON usu.cod_rol = rol.cod_rol
                LEFT JOIN
                    estado est ON usu.cod_est = est.cod_est
                WHERE 1 = 1";

        if ($busqueda) {
            $busqueda = $conexion->real_escape_string($busqueda);
            $sql .= " AND (usu.Nom_usu LIKE '%$busqueda%' OR
                                 usu.Ape_usu LIKE '%$busqueda%' OR
                                 usu.Cor_usu LIKE '%$busqueda%' OR
                                 usu.Tel_usu LIKE '%$busqueda%')";
        }

        if (!empty($roles)) {
            $roles_escapados = array_map(function($rol_id) use ($conexion) {
                return intval($rol_id);
            }, $roles);
            $roles_string = implode(',', $roles_escapados);
            $sql .= " AND usu.cod_rol IN ($roles_string)";
        }

        $sql .= " ORDER BY usu.Nom_usu ASC;";

        $resultado = $conexion->query($sql);
        $usuarios = [];
        if ($resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $fila['nom_rol'] = $fila['nom_rol'] ?? 'N/A';
                $fila['nom_est'] = $fila['nom_est'] ?? 'N/A';
                $usuarios[] = $fila;
            }
        }
        $conexion->close();
        return $usuarios;
    }

    public static function obtenerPorId($id) {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("SELECT
                                        u.Cod_usu,
                                        u.Nom_usu,
                                        u.Ape_usu,
                                        u.Tel_usu,
                                        u.Cor_usu,
                                        u.Dir_usu,
                                        u.cod_rol,
                                        r.nom_rol,
                                        u.cod_est,
                                        es.nom_est AS nom_estado,
                                        u.con_usu
                                    FROM usuario u
                                    LEFT JOIN rol r ON u.cod_rol = r.cod_rol
                                    LEFT JOIN estado es ON u.cod_est = es.cod_est
                                    WHERE u.Cod_usu = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $usuario;
    }

    public static function editar($id, $nom_usu, $ape_usu, $tel_usu, $cor_usu, $dir_usu, $cod_rol, $cod_est, $con_usu = null) {
        $conexion = conectarBD();

        $params = [];
        $types = "";

        $sql = "UPDATE usuario SET
                    Nom_usu = ?,
                    Ape_usu = ?,
                    Tel_usu = ?,
                    Cor_usu = ?,
                    Dir_usu = ?,
                    cod_rol = ?,
                    cod_est = ?";

        $params[] = $nom_usu;    $types .= "s";
        $params[] = $ape_usu;    $types .= "s";
        $params[] = $tel_usu;    $types .= "s";
        $params[] = $cor_usu;    $types .= "s";
        $params[] = $dir_usu;    $types .= "s";
        $params[] = $cod_rol;    $types .= "i";
        $params[] = $cod_est;    $types .= "i";

        if ($con_usu !== null && $con_usu !== '') {
            $sql .= ", con_usu = ?";
            $params[] = $con_usu;
            $types .= "s";
        }

        $sql .= " WHERE Cod_usu = ?";
        $params[] = $id;
        $types .= "i";

        $stmt = $conexion->prepare($sql);
        call_user_func_array([$stmt, 'bind_param'], array_merge([$types], $params));

        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function eliminar($id) {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("DELETE FROM usuario WHERE Cod_usu = ?");
        $stmt->bind_param("i", $id);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>
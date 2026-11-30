<?php
require_once 'conexion.php';

function verificarUsuarioExistente($conexionBBaseDatos, $nombreUsuario, $correo) {
    $sqlConsulta = "SELECT * FROM USUARIO WHERE nombre_usuario = :nombreUsuario OR correo_electronico = :correo";
    $sqlSentencia = $conexionBBaseDatos->prepare($sqlConsulta);
    $sqlSentencia->bindParam(':nombreUsuario', $nombreUsuario, PDO::PARAM_STR);
    $sqlSentencia->bindParam(':correo', $correo, PDO::PARAM_STR);
    $sqlSentencia->execute();
    
    return $sqlSentencia->rowCount(); 
}

function registrarUsuario($conexionBBaseDatos, $nombreReal, $nombreUsuario, $correo, $contrasena, $fechaNacimiento) {
    $hasheo = password_hash($contrasena, PASSWORD_DEFAULT);
    if ($hasheo === false) {
        return "Error al registrar el usuario, en seguridad.";
    }

    try {
        $conexionBBaseDatos->beginTransaction();
        $sql = "INSERT INTO USUARIO (nombre_real, nombre_usuario, correo_electronico, contraseña, fecha_de_nacimiento)
                VALUES (:nombreReal, :nombreUsuario, :correo, :contrasena, :fechaNacimiento)";
        $sqlSentencia = $conexionBBaseDatos->prepare($sql);
        $sqlSentencia->bindParam(':nombreReal', $nombreReal, PDO::PARAM_STR);
        $sqlSentencia->bindParam(':nombreUsuario', $nombreUsuario, PDO::PARAM_STR);
        $sqlSentencia->bindParam(':correo', $correo, PDO::PARAM_STR);
        $sqlSentencia->bindParam(':contrasena', $hasheo, PDO::PARAM_STR);
        $sqlSentencia->bindParam(':fechaNacimiento', $fechaNacimiento, PDO::PARAM_STR);
        $resultado = $sqlSentencia->execute();

        if ($resultado) {
            $conexionBBaseDatos->commit();
            return "Usuario registrado exitosamente";
        } else {
            $conexionBBaseDatos->rollBack();
            return "Error al registrar el usuario.";
        }

    } catch (PDOException $e) {
        $conexionBBaseDatos->rollBack();
        return "Error en la base de datos: " . $e->getMessage();
    }
}

function procesarRegistro() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nombreUsuario = trim($_POST['nombreUsur']);
        $nombreReal = trim($_POST['nombrePers']);
        $correo = trim($_POST['correoElect']);
        $fechaNacimiento = $_POST['FechNacimiento'];
        $contrasena = $_POST['contraOrig'];
        $contrasenaConfirm = $_POST['contraConfrm'];

        $conexionBaseDatos = conectarBD();
        if (!$conexionBaseDatos instanceof PDO) {
            echo "Error en la conexión";
            exit;
        }

        if (verificarUsuarioExistente($conexionBaseDatos, $nombreUsuario, $correo) > 0) {
            echo "El nombre de usuario o el correo ya están registrados";
            exit;
        }

        if ($contrasena !== $contrasenaConfirm) {
            echo "Las contraseñas no coinciden.";
            exit;
        }

        $resultadoRegistro = registrarUsuario($conexionBaseDatos, $nombreReal, $nombreUsuario, $correo, $contrasena, $fechaNacimiento);
        
        echo $resultadoRegistro;
        $conexionBaseDatos = null;

        exit;
    } else {
        echo "Método no permitido";
        exit;
    }
}

procesarRegistro();
?>

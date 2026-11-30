<?php
require_once 'conexion.php';

function validarContrasenas($contra1, $contra2) {
    if ($contra1 !== $contra2) {
        echo "Las contraseñas no coinciden. Por favor, vuelve a intentarlo.";
        return false;
    }
    if (empty($contra1) || strlen($contra1) < 6) {
        echo "La contraseña debe tener al menos 6 caracteres.";
        return false;
    }
    return true;
}

function validarToken(PDO $conexion, string $token) {
    date_default_timezone_set('EST5EDT');
    $sql = "SELECT id_usuario, id_token, expiracion FROM TOKEN_USUARIO 
            WHERE token = :token AND usado = 0 AND TIMESTAMPDIFF(MINUTE, NOW(), expiracion) >= 0";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':token', $token, PDO::PARAM_STR);
    if (!$stmt->execute()) {
        echo "Error al ejecutar la consulta para verificar el token.";
        return false;
    }
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $resultado ?: false;
}

function actualizarContrasena(PDO $conexion, int $id_usuario, string $nueva_contra) {
    $hash = password_hash($nueva_contra, PASSWORD_DEFAULT);
    $sql = "UPDATE USUARIO SET contraseña = :nueva_contra WHERE id_usuario = :id_usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nueva_contra', $hash, PDO::PARAM_STR);
    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $exito = $stmt->execute();
    $stmt->closeCursor();
    return $exito;
}

function marcarTokenComoUsado(PDO $conexion, int $id_token) {
    $sql = "UPDATE TOKEN_USUARIO SET usado = 1 WHERE id_token = :id_token";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id_token', $id_token, PDO::PARAM_INT);
    $exito = $stmt->execute();
    $stmt->closeCursor();
    return $exito;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_contra = trim($_POST['contraOrig'] ?? '');
    $confirmar_contra = trim($_POST['contraConfrm'] ?? '');
    $token = $_POST['token'] ?? '';

    if (!validarContrasenas($nueva_contra, $confirmar_contra)) {
        exit;
    }

    if (empty($token)) {
        echo "Token no proporcionado. No se puede realizar el cambio de contraseña.";
        exit;
    }

    try {
        $conexion = conectarBD();
        $resultadoToken = validarToken($conexion, $token);

        if (!$resultadoToken) {
            echo "El token es inválido o ha expirado.";
            exit;
        }

        $id_usuario = $resultadoToken['id_usuario'];
        $id_token = $resultadoToken['id_token'];
        if (actualizarContrasena($conexion, $id_usuario, $nueva_contra) && marcarTokenComoUsado($conexion, $id_token)) {
            echo "Contraseña actualizada correctamente. Ahora puedes iniciar sesión.";
        } else {
            echo "Ocurrió un error al actualizar la contraseña.";
        }
        $conexion = null;

    } catch (PDOException) {
        echo "Error";
    }
    exit;
}
?>

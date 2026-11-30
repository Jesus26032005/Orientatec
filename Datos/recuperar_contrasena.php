<?php
require_once 'conexion.php';

function obtenerUsuario($conexion, $usuario) {
    $sql = "SELECT id_usuario, correo_electronico FROM USUARIO WHERE nombre_usuario = :usuario OR correo_electronico = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $resultado;
}

function existeTokenValido($conexion, $id_usuario) {
    date_default_timezone_set('EST5EDT');
    $sql = "SELECT id_token FROM TOKEN_USUARIO WHERE id_usuario = :id_usuario AND usado = 0 AND TIMESTAMPDIFF(MINUTE, NOW(), expiracion) >= 0";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(":id_usuario", $id_usuario, PDO::PARAM_INT);
    $stmt->execute();
    $existe = $stmt->rowCount() > 0;
    $stmt->closeCursor();
    return $existe;
}

function generarYGuardarToken($conexion, $id_usuario) {
    $token = bin2hex(random_bytes(32));
    $expiracion = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $sql = "INSERT INTO TOKEN_USUARIO (id_usuario, token, expiracion) VALUES (:id_usuario, :token, :expiracion)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->bindParam(':token', $token, PDO::PARAM_STR);
    $stmt->bindParam(':expiracion', $expiracion, PDO::PARAM_STR);
    $exito = $stmt->execute();
    $stmt->closeCursor();
    return $exito ? $token : false;
}

function enviarCorreoRecuperacion($correo, $token) {
    global $config;
    $url = rtrim($config['base_url'], '/') . "/Subpaginas/creacionContraseña.php?token=" . urlencode($token);
    $asunto = "Recuperación de contraseña - OrientaTEC";

    $mensaje = "<html>
        <body>
            <h2>Recuperación de Contraseña</h2>
            <p>Hola usuario :D, vemos que has olvidado tu contraseña. Lamentamos eso y obviamente eso puede ser arreglado.</p>
            <p>Haz clic en el siguiente enlace para crear una nueva contraseña:</p>
            <p><a href='$url'>$url</a></p>
            <p>Este enlace es válido solo por 10 minutos, si no lo haces rápido, tendrás que volver a hacer el mismo procedimiento.</p>
            <p>Si no solicitaste este cambio, ignora este correo. Caso contrario ingresa el link y no respondas este correo.</p>
            <p>Saludos, <br>El equipo de OrientaTEC :D</p>
        </body>
    </html>";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: atencionusuario@orientatec.com\r\n";
    $headers .= "Reply-To: atencionusuario@orientatec.com\r\n";

    return mail($correo, $asunto, $mensaje, $headers);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($config['correo_habilitado'])) {
        echo "La recuperación de contraseña por correo no está disponible en esta versión.";
        exit;
    }

    $usuario = trim($_POST['correoElect']);

    try {
        $conexionBase = conectarBD();

        $datosUsuario = obtenerUsuario($conexionBase, $usuario);
        if (!$datosUsuario) {
            echo "No existe ningún usuario/correo registrado con el que ingresaste.";
            exit;
        }

        $id_usuario = $datosUsuario['id_usuario'];
        if (existeTokenValido($conexionBase, $id_usuario)) {
            echo "Ya existe un proceso de recuperación de contraseña en proceso, si no llegó a tu correo, espera 10 minutos.";
            exit;
        }

        $token = generarYGuardarToken($conexionBase, $id_usuario);
        if (!$token) {
            echo "Error al procesar la solicitud. Intente más tarde.";
            exit;
        }

        $correo = $datosUsuario['correo_electronico'];
        if (enviarCorreoRecuperacion($correo, $token)) {
            echo "Se ha enviado un correo con instrucciones para restablecer la contraseña. Revisa tu bandeja de entrada (y spam).";
        } else {
            echo "No se pudo enviar el correo. Intente más tarde.";
        }

        $conexionBase = null;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}

echo "Método no permitido.";
exit;
?>

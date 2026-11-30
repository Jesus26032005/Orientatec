<?php
require_once 'conexion.php';
function validarDatos($nombre, $correo, $asunto, $mensaje) {
    if (strlen($nombre) < 5) {
        echo "Escriba un nombre de más de 5 caracteres";
        return false;
    }

    if (!preg_match("/^[a-zA-Z]+$/", $nombre)) {
        echo "El nombre solo debe contener letras de la A a la Z, sin números";
        return false;
    }

    if (strlen($correo) == 0 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Escriba un correo válido";
        return false;
    }

    if (strlen($mensaje) == 0) {
        echo "Ingrese más de un carácter al mensaje";
        return false;
    }

    $valoresValidos = ['consulta', 'sugerencia', 'reporte'];
    if (!in_array($asunto, $valoresValidos)) {
        echo "Tipo de asunto inválido. Debe ser uno de: consulta, sugerencia, reporte";
        return false;
    }

    return true;
}

function insertarConsulta($conexion, $nombre, $correo, $mensaje, $asunto) {
    $sql = "INSERT INTO CONSULTA_DE_SOPORTE (nombre, correo, mensaje, asunto) 
            VALUES (:nombre, :correo, :mensaje, :asunto)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->bindParam(':mensaje', $mensaje, PDO::PARAM_STR);
    $stmt->bindParam(':asunto', $asunto, PDO::PARAM_STR);
    return $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $asunto = trim($_POST['asunto']);
    $mensaje = trim($_POST['mensaje']);

    if (!validarDatos($nombre, $correo, $asunto, $mensaje)) {
        exit;
    }

    try {
        $conexion = conectarBD();
        if (!$conexion) {
            echo "Error en la conexión";
            exit;
        }

        if (insertarConsulta($conexion, $nombre, $correo, $mensaje, $asunto)) {
            echo "Mensaje enviado con éxito";
        } else {
            echo "No se pudo enviar el mensaje. Intente más tarde.";
        }

        $conexion = null;

    } catch (PDOException ) {
        echo "Error al enviar mensaje";
    }

    exit;
}
?>

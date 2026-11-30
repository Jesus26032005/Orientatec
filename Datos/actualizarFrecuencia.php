<?php
session_start();
require_once 'conexion.php';
$conexion=conectarBD();

if (isset($_POST["id"])==true) {
    $id_lugar = (int)$_POST['id'];
    $id_usuario = $_SESSION['id_usuario'];

    try {
        $sentenciaSQL = "SELECT id FROM VISITAS WHERE id_usuario = :id_usuario AND id_lugar = :id_lugar";
        $sentenciaEjecutora = $conexion->prepare($sentenciaSQL);
        $sentenciaEjecutora->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $sentenciaEjecutora->bindParam(':id_lugar', $id_lugar, PDO::PARAM_INT);
        $sentenciaEjecutora->execute();

        if ($sentenciaEjecutora->rowCount() > 0) {
            $sentenciaSQL = "UPDATE VISITAS SET frecuencia = frecuencia + 1 WHERE id_usuario = :id_usuario AND id_lugar = :id_lugar";
            $sentenciaEjecutora = $conexion->prepare($sentenciaSQL);
            $sentenciaEjecutora->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $sentenciaEjecutora->bindParam(':id_lugar', $id_lugar, PDO::PARAM_INT);
            $sentenciaEjecutora->execute();

            echo "frcActualizada";
        } else {
            $sentenciaSQL = "INSERT INTO VISITAS (id_usuario, id_lugar, frecuencia) VALUES (:id_usuario, :id_lugar, 1)";
            $sentenciaEjecutora = $conexion->prepare($sentenciaSQL);
            $sentenciaEjecutora->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $sentenciaEjecutora->bindParam(':id_lugar', $id_lugar, PDO::PARAM_INT);
            $sentenciaEjecutora->execute();

            echo "frcActualizada"; 
        }
    } catch (PDOException) {
        echo "Error con el servidor";
    }
} else {
    echo "Errror no se proporcionó el ID del lugar.";
}
?>

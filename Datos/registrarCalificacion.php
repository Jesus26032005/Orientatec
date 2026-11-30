<?php
session_start();
$id_usuario= $_SESSION['id_usuario'];
header('Content-Type: application/json');
require_once 'conexion.php';
$id_punto = (int)$_POST['id'];
$calificacion = (int)$_POST['calificacion'];

if ($calificacion < 1 || $calificacion > 5) {
    echo "Ingrese un valor de entre 1 y 5";
    exit;
}

try {
    $conexionBaseDatos = conectarBD();
    
    $sentenciaEjecutoraValoracion = $conexionBaseDatos->prepare("INSERT INTO VALORACION_PUNTO (id_punto, id_usuario, calificacion, fecha_valoracion) VALUES (?, ?, ?, NOW())");
    $sentenciaEjecutoraValoracion->execute([$id_punto, $id_usuario, $calificacion]);
    
    $sentenciaEjecutoraPromedio = $conexionBaseDatos->prepare("SELECT AVG(calificacion) AS promedio FROM VALORACION_PUNTO WHERE id_punto = ?");
    $sentenciaEjecutoraPromedio->execute([$id_punto]);
    $promedio = $sentenciaEjecutoraPromedio->fetchColumn();
    
    $sentenciaEjecutoraActuali = $conexionBaseDatos->prepare("UPDATE PUNTO_DE_INTERES SET calificacion = ? WHERE id_punto = ?");
    $sentenciaEjecutoraActuali->execute([round($promedio), $id_punto]);
    
    echo "Calificación registrada";
} catch (Exception) {
    echo "Error en el servidor";
}
?>
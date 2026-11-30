<?php
require_once 'conexion.php';
try {
    $conexion=conectarBD();
    
    $sentenciaSQL = "SELECT * FROM CONSULTA_DE_SOPORTE ORDER BY fecha_envio DESC";
    $sentenciaEjecutora = $conexion->prepare($sentenciaSQL);
    $sentenciaEjecutora->execute();
    
    $resultados = $sentenciaEjecutora->fetchAll(PDO::FETCH_ASSOC);
    foreach ($resultados as &$consulta) {
        $consulta['asunto'] = ucfirst($consulta['asunto']);
    }

    echo json_encode($resultados);
    
} catch (PDOException) {
    echo "Error";
}
?>

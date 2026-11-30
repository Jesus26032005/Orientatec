<?php
require_once 'conexion.php';
try {
    $conexion=conectarBD();

    if (isset($_POST['id_consulta'])) {
        $idConsulta = $_POST['id_consulta'];

        $sentenciaSQL = "UPDATE CONSULTA_DE_SOPORTE SET estado = 'checado' WHERE id_consulta = :id_consulta";
        $sentenciaEjecutora = $conexion->prepare($sentenciaSQL);
        $sentenciaEjecutora->bindParam(':id_consulta', $idConsulta);
        $sentenciaEjecutora->execute();

        $sentenciaEliminacion = "DELETE FROM CONSULTA_DE_SOPORTE WHERE id_consulta = :id_consulta";
        $sentenciaEjecutoraEliminacion = $conexion->prepare($sentenciaEliminacion);
        $sentenciaEjecutoraEliminacion->bindParam(':id_consulta', $idConsulta);
        $sentenciaEjecutoraEliminacion->execute();

        echo "Éxito";
    } else {
        echo "Error: ID no recibido";
    }

} catch (PDOException $e) {
    echo "Error";
}
?>

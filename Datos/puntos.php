<?php
require_once 'conexion.php';

header("Content-Type: application/json");
$categoria=$_POST["categoria"];
$conexionBaseDatos = conectarBD();
if (!$conexionBaseDatos instanceof PDO) {
    echo "Error en la conexión";
    exit;
}

if (!$categoria) {
    echo json_encode([]);
    exit;
}
$consulta = $conexionBaseDatos->prepare("SELECT * FROM PUNTO_DE_INTERES WHERE categoria = :categoria");
$consulta->bindParam(':categoria', $categoria, PDO::PARAM_STR);
$consulta->execute();
$puntos = $consulta->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($puntos);
?>

<?php
session_start();
require_once 'conexion.php'; 
$conexion=conectarBD();

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['mensaje' => 'Eres usuario invitado, por lo tanto no tienes registros favoritos']);
    exit;
}
$id_usuario = $_SESSION['id_usuario']; 
$sql = "SELECT PUNTO_DE_INTERES.id_punto, PUNTO_DE_INTERES.nombre, PUNTO_DE_INTERES.categoria, VISITAS.frecuencia
        FROM VISITAS
        JOIN PUNTO_DE_INTERES ON VISITAS.id_lugar = PUNTO_DE_INTERES.id_punto
        WHERE VISITAS.id_usuario = :id_usuario
        ORDER BY VISITAS.frecuencia DESC 
        LIMIT 5";

$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
$stmt->execute();
$favoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($favoritos) {
    echo json_encode($favoritos);
} else {
    echo json_encode(['mensaje' => 'No tienes lugares favoritos pues eres usuario invitado.']);
}
?>

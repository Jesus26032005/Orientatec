<?php
session_start();

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol_usuario'])) {
    echo "Debes iniciar sesión o acceder como invitado para acceder a esta pagina.";
    exit;
}

switch ($_SESSION["rol_usuario"]) {
    case "admin" : 
        echo "Bienvenido Administrador, " . $_SESSION['nombre_usuario'];
    break;
    case "normal": 
        echo "Bienvenido usuario, " . $_SESSION['nombre_usuario'];
    break;
    default:
        echo "Bienvenido invitado, recuerda al ser invitado no tienes acceso a todas las funcionalidades.";
    break;
}
?>

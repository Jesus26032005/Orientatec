<?php
if (!isset($_GET['modo'])) {
    exit;
}
$modo = (int)$_GET['modo'];
session_start();

if(empty($_SESSION)) {
    echo "";
    exit;
} else {
   $_SESSION = []; 
    if (!session_destroy()) {
        echo "Error al cerrar la sesión. Por favor, intente de nuevo.";
        exit;
    }

    if ($modo == 1) {
        echo "¿Ya te vas? Entonces, como dijo mi ex, ¡adiós!";
        exit;
    } else {
        echo "Por cuestiones de control se ha cerrado la sesión exitosamente";
        exit;
    }
}
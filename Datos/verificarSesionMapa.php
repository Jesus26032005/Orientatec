<?php
session_start();

if ($_SESSION['id_usuario'] != 0) {
    echo "aceptado";
} else {
    echo "rechazado";
}
?>

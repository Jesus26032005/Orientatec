<?php
session_start();
if (isset($_POST['modo']) && $_POST['modo'] == 'invitado') {
    $_SESSION['id_usuario'] = 0; 
    $_SESSION['rol_usuario'] = 'invitado'; 
    $_SESSION['nombre_usuario'] = 'Invitado';

    echo "Exito en iniciar invitado";
} else {
    echo "error al inicializar invitado";
}
?>

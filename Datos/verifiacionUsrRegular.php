<?php
session_start();

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol_usuario'])) {
    echo "Debes iniciar sesión o acceder como invitado para acceder a esta pagina.";
    exit;
} else{
    if($_SESSION['id_usuario']==0){
        echo "invitado";
    } else if ($_SESSION["id_usuario"]==-1 && str_contains($_SESSION["rol_usuario"], "admin")){
        echo "usuario administrador";
    } else {
        echo "usuario normal";
    }
}
?>

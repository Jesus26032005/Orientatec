<?php
session_start();
require_once 'conexion.php';

function verificarUsuario($conexionBBaseDatos, $usuario, $contra, $contraConf) {
    if ($contra != $contraConf) {
        return "Las contraseñas ingresadas no coinciden.";
    }

    $sqlConsulta = "SELECT * FROM USUARIO WHERE nombre_usuario = :usuario OR correo_electronico = :usuario";
    $sentenciaConsulta = $conexionBBaseDatos->prepare($sqlConsulta);
    $sentenciaConsulta->bindParam(':usuario', $usuario, PDO::PARAM_STR);
    $sentenciaConsulta->execute();
    $resultado = $sentenciaConsulta->fetch(PDO::FETCH_ASSOC);

    if ($resultado == false) {
        return "Usuario o correo no registrado, cree una cuenta o verifique los datos ingresados.";
    }

    if (!password_verify($contra, $resultado['contraseña'])) {
        return "Contraseña incorrecta, inténtelo de nuevo.";
    }

    $_SESSION['id_usuario'] = $resultado['id_usuario'];
    $_SESSION['nombre_usuario'] = $resultado['nombre_usuario'];
    $_SESSION['rol_usuario'] = $resultado['rol'];

    return "Exito";
}

function procesarLogin() {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = filter_var(trim($_POST['corrUsuar']), FILTER_SANITIZE_STRING);
        $contra = $_POST['contraOrig'];
        $contraConf = $_POST['contraConfrm'];

        $conexionBaseDatos = conectarBD();

        $resultadoLogin = verificarUsuario($conexionBaseDatos, $usuario, $contra, $contraConf);
        echo $resultadoLogin;
        $conexionBaseDatos = null; 
    } else {
        echo "Método no permitido.";
    }
}
procesarLogin();
?>

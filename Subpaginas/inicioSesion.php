<?php
    // Intentar conectar a la base de datos
    try {
        require_once '../Datos/conexion.php';
        $conexion=conectarBD();
        $conexion=null;
    } catch (Exception $e) {
        header('Location: ../errorServidor.html');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Estilos/estilosBase.css">
    <link rel="stylesheet" href="../Estilos/estiloFormulario.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="../Scripts/formulario.js"></script>
    <script src="../Scripts/cerrarSesionAux.js"></script>
    <title>Inicio de sesión</title>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Volver al menú principal</a></li>
                <li class="nav_item"><a href="registroCuenta.php" class="nav_link">No tengo cuenta</a></li>
            </ul>
            <div class="nav_logo">
                <img src="../Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            </div>
            <div class="btn">
                <a href="#nav" class="nav_hamburguer">
                    <img src="../Imagenes/Icono_menu.png" class="nav_icon" alt="Icono de menú inicial">
                </a>
                <a href="#" class="nav_close">
                    <img src="../Imagenes/menu_icon_x.png" class="nav_icon" alt="Icono de menú cerrado">
                </a>
            </div>
        </nav>
    </header>
    <main>
        <section id="contIniSesion" class="contIniRegis">
            <h2>INICIAR SESIÓN</h2>
            <img src="../Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            <div id="textPresnt">
                <p>Accede a tu cuenta para comenzar a explorar el mapa interactivo, tener acceso a distintas páginas y distintas opciones personalizables como calificar los lugares dentro de la Escuela Nacional de Medicina y Homeopatía.</p>
                <p>Solo ingresa tus datos en el siguiente formulario.</p>
            </div>
            <div id="formulario">
                <form action="" method="post" enctype="application/x-www-form-urlencoded" id="form">
                    <label for="corrUsuar">Correo electrónico o nombre de usuario:</label>
                    <input type="text" name="corrUsuar" id="corrUsuar" class="prdt inicRegis" placeholder="JuanJK/orien@gmail.com" maxlength="30" required>
                    <label for="contraOrig">Contraseña:</label>
                    <div class="contConstr">
                        <input type="password" name="contraOrig" id="contraOrig" class="inicRegis" maxlength="15" required>
                        <span class="icono-ojo" onclick="mostrarConstraseña(this)">👁️</span>
                    </div>
                    <label for="contraConfrm">Confirmar contraseña:</label>
                    <div class="contConstr">
                        <input type="password" name="contraConfrm" id="contraConfrm" class="inicRegis" maxlength="15" required>
                        <span class="icono-ojo" onclick="mostrarConstraseña(this)">👁️</span>
                    </div>
                    <input type="hidden" name="modo" value="inicioSesion" id="modo">
                    <input type="submit" value="Iniciar sesión" class="btnEnvRegisIni">
                </form>
                <span id="mensajeRegistro" class="oculto"></span>
                <script src="../Scripts/registroInicio.js"></script>
                <a href="recuperacionContraseña.php" class="auxBotones">¿Olvidaste tu contraseña? Haz clic en el botón</a>
                <a href="#" id="inicioComoInvitado" class="auxBotones">Iniciar sesión como invitado</a>
                <script src="../Scripts/creacionInvitado.js"></script>
            </div>
        </section>
    </main>
</body>
</html>

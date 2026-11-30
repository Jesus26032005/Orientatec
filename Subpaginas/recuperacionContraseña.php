<?php
    try {
        require_once '../Datos/conexion.php';
        $conexion=conectarBD();
        $conexion=null;
    } catch (Exception $e) {
        header('Location: errorServidor.html');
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
    <title>Recuperación de contraseña</title>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Volver al menú principal</a></li>
                <li class="nav_item"><a href="inicioSesion.php" class="nav_link">Acabo de recordar mi contraseña</a></li>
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
        <section id="contIniSesion" class="contContrain">
            <h2>RECUPERACIÓN DE CONTRASEÑA</h2>
            <img src="../Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            <div id="textPresnt">
                <p>¿Olvidaste tu contraseña? No te preocupes, todos olvidamos cosas de vez en cuando.</p>
                <p>Ingresa el correo electrónico o usuario con el que estés registrado y te enviaremos un enlace para que puedas restablecer tu contraseña de forma segura.</p>
            </div>
            <div id="formulario">
                <form action="" method="post" enctype="application/x-www-form-urlencoded" id="form">
                    <label for="correoElect">Correo electrónico</label>
                    <input type="email" name="correoElect" id="correoElect" class="prdt contrnipn" placeholder="xcomcuenta@gmail.com" maxlength="30" required>
                    <input type="submit" value="Recuperar contraseña" class="btnEnvContr">
                </form>
                <span id="mensajeRecuperacion"></span>
                <script src="../Scripts/recuperarContraseña.js"></script>
            </div>
            <div class="nota">
                <p>📩 Te enviaremos un correo con un enlace válido por 10 minutos para que puedas crear una nueva contraseña. Si no ves el correo en tu bandeja de entrada, revisa también la carpeta de spam o promociones.</p>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

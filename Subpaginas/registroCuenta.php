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
    <title>Registro de cuenta</title>
    <script src="../Scripts/formulario.js"></script>
    <script src="../Scripts/cerrarSesionAux.js"></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Volver al menú principal</a></li>
                <li class="nav_item"><a href="inicioSesion.php" class="nav_link">Ya tengo cuenta</a></li>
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
            <h2>REGISTRO DE USUARIO</h2>
            <img src="../Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            <div id="textPresnt">
                <p>Bienvenido a OrientaTEC, tu herramienta digital de orientación dentro del campus.</p>
                <p>Para ofrecerte una mejor experiencia personalizada y ayudarte en ella, por favor crea tu cuenta completando el siguiente formulario.</p>
            </div>
            <div id="formulario">
                <form action="" method="post" enctype="application/x-www-form-urlencoded" id="form">
                    <label for="nombrePers">Nombre Completo:</label>
                    <input type="text" name="nombrePers" id="nombrePers" class="prdt inicRegis" placeholder="Juan Martínez" maxlength="30" required>
                    <label for="nombreUsur">Nombre de usuario:</label>
                    <input type="text" name="nombreUsur" id="nombreUsur" class="prdt inicRegis" placeholder="KiritoSAO1969" maxlength="15" required>
                    <label for="correoElect">Correo electrónico</label>
                    <input type="email" name="correoElect" id="correoElect" class="prdt inicRegis" placeholder="xcomcuenta@gmail.com" maxlength="30" required>
                    <label for="FechNacimiento">Fecha de nacimiento:</label>
                    <input type="date" id="FechNacimiento" class="prdt inicRegis" name="FechNacimiento" min="1935-06-01" max="2007-01-01" required>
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
                    <label for="terminosCondc" id="labTermCond">Acepto los términos y condiciones</label>
                    <a href="" id="terminosCondcLink">Ver términos y condiciones</a>
                    <input type="checkbox" name="terminosCondc" id="terminosCondc" value="terminosCondc" required>
                    <input type="hidden" name="modo" value="registro" id="modo">
                    <input type="submit" value="Registrar usuario" class="btnEnvRegisIni">
                </form>
                <span id="mensajeRegistro"></span>
                <script src="../Scripts/registroInicio.js"></script>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

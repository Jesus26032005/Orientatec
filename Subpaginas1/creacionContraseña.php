<?php
    // Intentar conectar a la base de datos
    try {
        require_once 'conexion.php';
        conectarBD();
    } catch (Exception $e) {
        // Si la conexión falla, redirigir a errorServidor.html
        header('Location: errorServidor.html');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./Estilos/estilosBase.css">
    <link rel="stylesheet" href="./Estilos/estiloFormulario.css">
    <link rel="icon" href="./Imagenes/Icono.png" type="image/x-icon">
    <script src="./Scripts/formulario.js"></script>
    <title>Creación nueva contraseña</title>
</head>

<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="index.php" class="nav_link">Volver al menú principal</a></li>
                <li class="nav_item"><a href="inicioSesion.php" class="nav_link">Acabo de recordar mi contraseña</a>
                </li>
            </ul>
            <div class="nav_logo">
                <img src="./Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            </div>
            <div class="btn">
                <a href="#nav" class="nav_hamburguer">
                    <img src="./Imagenes/Icono_menu.png" class="nav_icon" alt="Icono de menú inicial">
                </a>
                <a href="#" class="nav_close">
                    <img src="./Imagenes/menu_icon_x.png" class="nav_icon" alt="Icono de menú cerrado">
                </a>
            </div>
        </nav>
    </header>
    <main>
        <section id="contIniSesion" class="contContrain">
            <h2>RECUPERACIÓN DE CONTRASEÑA</h2>
            <img src="./Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            <div id="textPresnt">
                <p>Estás a un paso de recuperar tu cuenta.</p>
                <p>Por favor, ingresa una nueva contraseña segura para acceder nuevamente a OrientaTEC.</p>
            </div>
            <div id="formulario">
                <form action="" method="post" enctype="application/x-www-form-urlencoded" id="form">
                    <label for="contraOrig">Nueva contraseña:</label>
                    <div class="contConstr">
                        <input type="password" name="contraOrig" id="contraOrig" class="contrnipn" maxlength="15"
                            required>
                        <span class="icono-ojo" onclick="mostrarConstraseña(this)">👁️</span>
                    </div>
                    <label for="contraConfrm">Confirmar nueva contraseña:</label>
                    <div class="contConstr">
                        <input type="password" name="contraConfrm" id="contraConfrm" class="contrnipn" maxlength="15"
                            required>
                        <span class="icono-ojo" onclick="mostrarConstraseña(this)">👁️</span>
                    </div>
                    <input type="submit" value="Registrar nueva contraseña" class="btnEnvContr">
                    <span id="mensajeRecuperacion"></span>
                    <script src="./Scripts/crearContraseña.js"></script>
                </form>
            </div>
            <div class="nota">
                <p>📌 Tu nueva contraseña reemplazará a la anterior. Después de hacer el cambio, se te redirigirá a la
                    ventana de iniciar sesión, donde podrás iniciar sesión normalmente.</p>
            </div>
        </section>
    </main>
</body>

</html>
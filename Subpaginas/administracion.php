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
    <title>Soporte Administración</title>
    <link rel="stylesheet" href="../Estilos/estilosBase.css">
    <link rel="stylesheet" href="../Estilos/estilosAdministracion.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="../Scripts/verifAdministración.js" defer></script>
    <script src="../Scripts/administracion.js" defer></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Inicio</a></li>
                <li class="nav_item"><a href="mapaInteractivo.php" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="puntosInteres.php" class="nav_link">Puntos de interés</a></li>
                <li class="nav_item"><a href="QuienesSomos.php" class="nav_link">¿Quiénes somos?</a></li>
                <li class="nav_item"><a href="SoporteFAQ.php" class="nav_link">Soporte/FAQ</a></li>
                <li class="nav_item"><a href="inicioSesion.php" id="link_act" class="nav_link">Acceder</a></li>
                <li class="nav_item"><a href="registroCuenta.php" class="nav_link">Registrarse</a></li>
            </ul>
            <div class="nav_logo">
                <img src="../Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            </div>
            <div class="btn">
                <a href="#nav" class="nav_hamburguer">
                    <img src="../Imagenes/Icono_menu.png" class="nav_icon" alt="Icono de menú">
                </a>
                <a href="#" class="nav_close">
                    <img src="../Imagenes/menu_icon_x.png" class="nav_icon" alt="Icono de cerrar menú">
                </a>
            </div>
        </nav>
    </header>
    <main>
        <div id="tituloPrincipal">
            <h1>ADMINISTRACION</h1>
        </div>
        <section id="contIntr" class="cuadradoLat">
            <div id="textIntr">
                <h2 class="h2tileletr">Introducción</h2>
                <p>En esta sección, como usuario de tipo administrador podrás visualizar todos los mensajes enviados al soporte de OrientaTEC. Estos mensajes provienen de los usuarios y pueden contener preguntas, quejas o solicitudes que requieren atención. El rol del administrador es gestionar estos mensajes de forma eficiente, asegurando que se resuelvan a tiempo y se mantenga la comunicación organizada.</p>
                <p>Además de visualizar los mensajes, tendrás la capacidad de marcarlos como "checados" una vez que se haya proporcionado una respuesta o solución. Esto permitirá que los mensajes resueltos sean eliminados del sistema para mantener la bandeja de entrada limpia y organizada. En esta plataforma, tu objetivo es facilitar la gestión de soporte de OrientaTEC, asegurando que todas las consultas sean atendidas con prontitud.</p>
                <p>Como administrador, tendrás acceso a todas las consultas en la base de datos, lo que te permite tomar decisiones informadas y proporcionar respuestas rápidas y eficaces. Esta herramienta es esencial para mantener una comunicación fluida entre los usuarios y el equipo de administración de OrientaTEC.</p>
                <img src="../Imagenes/administracionPresentacion.png" alt="Imagen icono de administración">
            </div>
        </section>
        <section id="soporteAdmin" class="cuadradoLat">
            <h2>Mensajes enviados a OrientaTEC</h2>
            <div id="consultas"></div>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

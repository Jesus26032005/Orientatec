<?php
try {
    require_once './Datos/conexion.php';
    conectarBD();
} catch (Exception $e) {
    header('Location: ./Subpaginas/errorServidor.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./Estilos/estilosBase.css">
    <link rel="stylesheet" href="./Estilos/estiloInicio.css">
    <link rel="icon" href="./Imagenes/Icono.png" type="image/x-icon">
    <title>Página de inicio</title>
    <script src="./Scripts/verifIndex.js"></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="index.php" class="nav_link" id="link_act">Inicio</a></li>
                <li class="nav_item"><a href="Subpaginas/mapaInteractivo.php" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="Subpaginas/puntosInteres.php" class="nav_link">Puntos de interés</a></li>
                <li class="nav_item"><a href="Subpaginas/QuienesSomos.php" class="nav_link">¿Quiénes somos?</a></li>
                <li class="nav_item"><a href="Subpaginas/SoporteFAQ.php" class="nav_link">Soporte/FAQ</a></li>
                <li class="nav_item"><a href="Subpaginas/inicioSesion.php" class="nav_link">Acceder</a></li>
                <li class="nav_item"><a href="Subpaginas/registroCuenta.php" class="nav_link">Registrarse</a></li>
            </ul>
            <div class="nav_logo">
                <img src="./Imagenes/Icono_menu.png" alt="Icono de OrientaTEC">
            </div>
            <div class="btn">
                <a href="#nav" class="nav_hamburguer">
                    <img src="./Imagenes/Icono_menu.png" class="nav_icon" alt="Icono de menú">
                </a>
                <a href="#" class="nav_close">
                    <img src="./Imagenes/menu_icon_x.png" class="nav_icon" alt="Icono de cerrar menú">
                </a>
            </div>
        </nav>
    </header>
    <main>
        <div id="contPresent">
            <div id="textPrsnt">
                <img src="./Imagenes/icono_mapa.png" alt="Icono de mapa">
                <h1>Bienvenido a OrientaTEC</h1>
                <img src="./Imagenes/icono_brujula.png" alt="Icono de brújula">
            </div>
            <div id="imgPrsnt">
                <img src="./Imagenes/fondo_ENMH.png" alt="Foto de la Escuela Nacional de Medicina y Homeopatía">
            </div>
        </div>
        <section id="contBienve">
            <div class="conth2">
                <h2 class="h2tilebackg">Bienvenida y Propósito</h2>
            </div>
            <div id="bienvInf">
                <div id="imgBienv">
                    <img src="./Imagenes/Icono.png" alt="">
                </div>
                <div id="textBienv">
                    <p>Bienvenido a OrientaTEC, tu herramienta digital de confianza para explorar y orientarte dentro de la Escuela Nacional de Medicina y Homeopatía.<br> Nuestro propósito es claro: facilitar el desplazamiento de alumnos, docentes (prof.), administrativos, visitantes y padres, proporcionando rutas claras, puntos de interés destacados y la posibilidad de encontrar cualquier lugar en el campus de forma rápida y sencilla.<br> Con OrientaTEC, podrás navegar con total seguridad, ahorrar tiempo y vivir una experiencia más fluida dentro de la institución.</p>
                </div>
            </div>
        </section>
        <section id="contSecNav">
            <div class="conth2">
                <h2 class="h2tilebackg">Secciones principales</h2>
            </div>
            <div id="imgCarrsl">
                <img src="./Imagenes/icono_mapa2.webp" alt="Icono de sección de mapa">
                <img src="./Imagenes/icono_marcadores.png" alt="Icono de sección de puntos de interés">
                <img src="./Imagenes/icono_nosotros.png" alt="Icono de sección de quiénes somos">
                <img src="./Imagenes/icono_soporte.png" alt="Icono de sección de soporte y preguntas frecuentes">
            </div>
            <div id="textSec">
                <p>A lo largo de esta plataforma encontrarás varias secciones diseñadas para facilitar tu experiencia de navegación y ayudarte a ubicarte de manera rápida y eficiente dentro de la institución. Cada sección cumple una función específica para que puedas acceder a la información que necesitas sin complicaciones. Una descripción de estas son las siguientes:</p>
                <ul>
                    <li>Mapa Interactivo: Explora el campus a través de nuestro mapa digital, visualiza rutas y localiza puntos de interés fácilmente.</li>
                    <li>Información de Puntos de Interés: Consulta detalles importantes de ubicaciones clave como laboratorios, cafeterías, áreas deportivas, salones y más.</li>
                    <li>Quiénes Somos: Conoce el propósito de OrientaTEC, nuestra misión, visión y al equipo detrás de este proyecto.</li>
                    <li>Soporte y Preguntas Frecuentes (FAQ): ¿Tienes dudas o problemas? Visita nuestro apartado de soporte y preguntas para resolver tus preguntas o pedir soporte directamente.</li>
                </ul>
                <div id="linksSsect">
                    <a href="Subpaginas/mapaInteractivo.php">Mapa interactivo</a>
                    <a href="Subpaginas/puntosInteres.php">Puntos de interés</a>
                    <a href="Subpaginas/QuienesSomos.php">¿Quiénes somos?</a>
                    <a href="Subpaginas/SoporteFAQ.php">Soporte / Preguntas</a>
                </div>
            </div>
        </section>
        <section id="contBusq">
            <div class="conth2">
                <h2 class="h2tilebackg">Búsqueda Rápida</h2>
            </div>
            <div id="busqInf">
                <p>¿Buscas un aula, laboratorio, área o sección específica?</p>
                <p>Utiliza nuestro campo de búsqueda rápida. Solo escribe el nombre del espacio o palabra clave, y accede directamente a su ubicación en el mapa.</p>
            </div>
        </section>
        <section id="contNotif">
            <div class="conth2">
                <h2 class="h2tilebackg">Notificaciones Importantes</h2>
                <p>Actualmente la sección de mapa está inhabilitada y la sección de puntos de interés no tiene imágenes.</p>
            </div>
            <div id="notifInf">
                <p>Mantente atento a nuestras alertas y anuncios destacados. Aquí te informaremos sobre:</p>
                <ul>
                    <li>Actualizaciones de mapas o rutas.</li>
                    <li>Cambios en la ubicación de áreas.</li>
                    <li>Nuevas funciones o mejoras de la plataforma.</li>
                    <li>Mantenimiento programado del sistema.</li>
                </ul>
                <p>¡Te recomendamos revisar esta sección cada vez que ingreses!</p>
            </div>
        </section>
        <section id="contCredit">
            <div class="conth2">
                <h2 class="h2tilebackg">Créditos</h2>
            </div>
            <div id="creditInf">
                <p>Este proyecto fue desarrollado por estudiantes de la Escuela Superior de Cómputo como parte de un proyecto académico. Agradecemos a todos los involucrados por su dedicación y esfuerzo.</p>
                <p>Para más información, visita nuestra sección "Quiénes somos".</p>
                <p>Martínez Alor Zaddkiel de Jesús</p>
                <p>Fecha de modificación: 27/04/25</p>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

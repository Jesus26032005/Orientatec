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
    <title>¿Quiénes somos?</title>
    <link rel="stylesheet" href="../Estilos/estilosBase.css">
    <link rel="stylesheet" href="../Estilos/EstilosAcNosotros.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="../Scripts/verifRegular.js" defer></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Inicio</a></li>
                <li class="nav_item"><a href="mapaInteractivo.php" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="puntosInteres.php" class="nav_link">Puntos de interés</a></li>
                <li class="nav_item"><a href="QuienesSomos.php" id="link_act" class="nav_link">¿Quiénes somos?</a></li>
                <li class="nav_item"><a href="SoporteFAQ.php" class="nav_link">Soporte/FAQ</a></li>
                <li class="nav_item"><a href="inicioSesion.php" class="nav_link">Acceder</a></li>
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
            <h1>ACERCA DE NOSOTROS</h1>
        </div>
        <section id="sectNosotr" class="cuadradoLat">
            <div id="imgParteIntr">
                <img src="../Imagenes/Icono.png" alt="Icono de OrientaTEC">
            </div>
            <div id="contPartIntr">
                <h2 class="h2tileletr">¿Qué es OrientaTEC?</h2>
                <article id="textPartIntr">
                    <h3>Una breve introducción</h3>
                    <p>OrientaTEC es una plataforma digital creada para mejorar la experiencia de orientación y desplazamiento dentro de la Escuela Nacional de Medicina y Homeopatía. Nuestro propósito es facilitar que cualquier persona (sin importar su grado de familiaridad con el plantel) pueda encontrar fácilmente espacios, rutas y servicios dentro de la institución, promoviendo así un entorno más eficiente, puntual y organizado.<br>A través de un mapa interactivo y una interfaz intuitiva, buscamos apoyar a estudiantes, docentes, personal administrativo, padres de familia y visitantes en su recorrido diario por el campus.</p>
                </article>
            </div>
        </section>
        <section id="sectGuia" class="cuadradoLat">
            <h2 class="h2tileletr">Lo que nos guía</h2>
            <div id="contGuia">
                <article class="contEnfq">
                    <h3>Misión</h3>
                    <p>La misión de OrientaTEC es proporcionar a la comunidad escolar (estudiantes, docentes, administrativos, padres de familia) y visitantes, una plataforma web interactiva donde se facilite la identificación y localización precisa de espacios físicos dentro de la institución, permitiendo con ello que cualquier usuario pueda ubicar fácilmente dónde se encuentra, conocer rutas óptimas de un punto a otro y acceder a información clave de cada punto de interés.</p>
                </article>
                <hr>
                <article class="contEnfq">
                    <h3>Visión</h3>
                    <p>Nuestra visión es transformar la experiencia del usuario al desplazarse dentro de una institución educativa. Aspiramos a que cualquier persona, sin importar si es su primera visita o ya forma parte del plantel, pueda moverse con confianza y sin complicaciones. Queremos ser la herramienta digital de orientación escolar más confiable, moderna y accesible, comenzando con la Escuela Nacional de Medicina y Homeopatía, facilitando la localización de espacios clave y mejorando la experiencia de navegación dentro del campus.</p>
                </article>
            </div>
        </section>
        <section id="sectEquip" class="cuadradoLat">
            <h2 class="h2tileletr">Conoce al equipo</h2>
            <article id="contEquipo">
                <div id="textNuesCont">
                    <h3>Nuestro equipo</h3>
                    <p>Actualmente, OrientaTEC está desarrollado principalmente por una persona, quien se encarga de la planeación, diseño y ejecución del proyecto. Además, contamos con el apoyo de un asesor académico y un participante en análisis de campo, quienes colaboran proporcionando información clave sobre la infraestructura, los recorridos y las necesidades reales de orientación dentro de la Escuela Nacional de Medicina y Homeopatía. Esta colaboración asegura que el proyecto esté alineado con la realidad del plantel y responda de manera efectiva a las necesidades de la comunidad escolar.</p>
                </div>
                <div id="particpCont">
                    <div class="indvPart">
                        <img src="../Imagenes/profesorCreacionPagina.png" alt="Imagen de profesor que apoya la creación de la página">
                        <ul>
                            <li>Nombre: Profesor Soto</li>
                            <li>Rol: Brinda acompañamiento al proyecto. Se encarga de validar el enfoque general, supervisar y checar el avance del proyecto</li>
                        </ul>
                    </div>
                    <div class="indvPart">
                        <img src="../Imagenes/creadorPaginaFoto.jpg" alt="Foto del creador de la página">
                        <ul>
                            <li>Nombre: Martínez Alor Zaddkiel de Jesús</li>
                            <li>Rol: Responsable del diseño, programación y estructura de la plataforma. Supervisa la arquitectura del sitio, el mapa interactivo, la navegación y el contenido.</li>
                        </ul>
                    </div>
                    <div class="indvPart">
                        <img src="../Imagenes/ApoyoCreacionPagina.png" alt="Imagen icono de personal de apoyo para la creación de la página">
                        <ul>
                            <li>Nombre: Estudiante de la ENMH</li>
                            <li>Rol: Apoya activamente por el plantel, la recopilación de datos espaciales y la verificación de los puntos de interés.</li>
                        </ul>
                    </div>
                </div>
            </article>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

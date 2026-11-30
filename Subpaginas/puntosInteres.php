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
    <title>Puntos de interés</title>
    <link rel="stylesheet" href="../Estilos/estilosBase.css">
    <link rel="stylesheet" href="../Estilos/estiloPuntos.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="../Scripts/verifRegular.js" defer></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Inicio</a></li>
                <li class="nav_item"><a href="mapaInteractivo.php" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="puntosInteres.php" class="nav_link" id="link_act">Puntos de interés</a></li>
                <li class="nav_item"><a href="QuienesSomos.php" class="nav_link">¿Quiénes somos?</a></li>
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
        <div id="titlePrincipal">
            <h1>Puntos de interés</h1>
        </div>
        <section id="sectIntrodtoria" class="cuadradoNorm">
            <div id="contIntText">
                <h2>¿Qué se encuentra aquí?</h2>
                <div id="contPtext">
                    <p>En esta sección encontrarás información detallada sobre los diferentes puntos de interés distribuidos en la escuela, los cuales han sido integrados al mapa interactivo de OrientaTEC para facilitar su orientación y mejorar la experiencia de quienes transitan por las instalaciones. Cada espacio cumple una función específica en la vida académica, administrativa, científica y recreativa de la comunidad, por lo que conocerlos es fundamental para aprovechar al máximo los servicios, recursos y entornos que ofrece nuestra institución.</p>
                    <p>A continuación, se presentan los puntos de interés divididos en cuatro categorías principales: infraestructura y servicios generales, académico y administrativo, laboratorios y aulas, y deportes y alimentación. Esta organización te permitirá ubicar de forma más clara y rápida cada área según su propósito.</p>
                </div>
            </div>
            <div id="contImg">
                <img src="../Imagenes/clinicaAcupuntura.jpg" alt="Imagen clínica de Acupuntura">
                <img src="../Imagenes/farmaciaHomeopatica.jpg" alt="Imagen Farmacia Homeopática">
                <img src="../Imagenes/gimnasioPrincipal.jpg" alt="Imagen Gimnasio Principal">
                <img src="../Imagenes/biblioteca.jpg" alt="Imagen biblioteca">
            </div>
        </section>
        <section id="sectTarjet">
            <h2>Escoge el área a conocer</h2>
            <div id="botones">
                <button class="filtro" value="infr y serv">Infraestructura</button>
                <button class="filtro" value="acdm y adm">Académico</button>
                <button class="filtro" value="lab">Laboratorios</button>
                <button class="filtro" value="dep y alim">Deportes y Alimentos</button>
            </div>
            <div id="contenedorTarjetas"></div>
            <script src="../Scripts/puntos.js"></script>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

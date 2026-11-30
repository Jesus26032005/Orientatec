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
    <title>Mapa interactivo</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <link rel="stylesheet" href="../Estilos/estilosBase.css">
    <link rel="stylesheet" href="../Estilos/estiloMapa.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="../Scripts/verifRegular.js" defer></script>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Inicio</a></li>
                <li class="nav_item"><a href="#" id="link_act" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="puntosInteres.php" class="nav_link">Puntos de interés</a></li>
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
        <div id="tituloPrincipal">
            <h1>BIENVENIDO AL MAPA INTERACTIVO</h1>
        </div>
        <section class="cuadradoSinPad" id="mapaInteractivo">
            <h2>Encuentra el lugar que requieras:</h2>
            <div id="mapaDiv">
                <div id="infoMarcador" class="oculto"></div>
            </div>
            <script src="../Scripts/mapaInteractivo.js"></script>
        </section>
        <section class="cuadradoHermano" id="barraHerram">
            <h2>Barra de herramientas</h2>
            <article class="barraHerramientas">
                <h3>Intenta buscar tu sitio o deshabilitar la aparición de ciertos puntos</h3>
                <label for="busquedaPunto">Búsqueda punto:</label>
                <div id="inptBusq">
                    <input type="text" id="busquedaPunto" placeholder="Buscar..." autocomplete="off" maxlength="30">
                    <ul id="sugerencias" class="sugerencias-lista"></ul>
                </div>
            </article id="filtros">
            <article class="filtros">
                <h3>Filtro categorías</h3>
                <div id="inputsCategorias">
                    <div class="categoriaInput">
                        <label for="check1">Infraestructura/ Servicios generales</label>
                        <input type="checkbox" id="check1" value="infr y serv" onchange="filtrarCategorias()">
                    </div>
                    <div class="categoriaInput">
                        <label for="check2">Académico/ Administración</label>
                        <input type="checkbox" id="check2" value="acdm y adm" onchange="filtrarCategorias()">
                    </div>
                    <div class="categoriaInput">
                        <label for="check3">Laboratorios</label>
                        <input type="checkbox" id="check3" value="lab" onchange="filtrarCategorias()" checked>
                    </div>
                    <div class="categoriaInput">
                        <label for="check4">Deporte/Alimentación</label>
                        <input type="checkbox" id="check4" value="dep y alim" onchange="filtrarCategorias()">
                    </div>
                </div>
            </article>
        </section>
        <section class="cuadradoLatSinAlt" id="instrucFavoritos">
            <h2>Algunas configuraciones adicionales</h2>
            <article id="instrucciones">
                <h3>Instrucciones para llegar a la ubicación</h3>
                <p>Nota: Las instrucciones se han generado utilizando un algoritmo basado en los puntos por los que debe pasar el usuario. 
                    Las variaciones en el tiempo aproximado de recorrido dependen de la velocidad del usuario. En general, se ha calculado con base a una 
                    velocidad promedio de caminata de 1.4 m/s, por lo que el tiempo estimado puede variar dependiendo de la velocidad real del usuario.
                </p>
            </article>
            <article id="favoritos">
                <h3></h3>
            </article>
        </section>
        <section class="cuadradoLatSinAlt" id="guiaUso">
            <h2>🗺️ ¿Cómo usarlo?</h2>
            <div id="miniTexto">
                <p>El Mapa Interactivo de OrientaTEC está diseñado para ofrecerte una experiencia sencilla y eficiente. Sigue estos pasos para aprovechar todas sus funciones:</p>
            </div>
            <article>
                <h3>¡Todo a tu alcance!</h3>
                <div class="instrucciones">
                    <h4>1. Explora el mapa</h4>
                    <ul>
                        <li>Visualiza la distribución del campus en el nivel seleccionado.</li>
                        <li>Navega libremente sobre el plano para observar los espacios disponibles.</li>
                    </ul>
                </div>
                <div class="instrucciones">
                    <h4>2. Usa la barra de herramientas</h4>
                    <ul>
                        <li>Buscar punto: Escribe el nombre del lugar que quieres localizar (por ejemplo, "Biblioteca", "Laboratorio de Farmacología") y encuéntralo rápidamente en el mapa.</li>
                        <li>Filtro de categorías: Marca o desmarca las casillas para visualizar solo los tipos de lugares que te interesan.</li>
                    </ul>
                </div>
                <div class="instrucciones">
                    <h4>3. Ajusta la vista</h4>
                    <ul>
                        <li>En una computadora, existen varias formas de navegar por el mapa. Puedes hacer clic y mantener el botón del ratón presionado sobre el mapa para moverlo y explorar diferentes áreas. Para hacer zoom, puedes usar la rueda del ratón para acercar o alejar, o realizar un doble clic en la pantalla. En dispositivos móviles, la interacción se adapta a las características táctiles. Al tocar y mantener el dedo sobre el mapa, puedes moverlo de manera similar a como lo harías con un clic y arrastre en el ordenador. Para hacer zoom, basta con utilizar el gesto de pellizcar con los dedos.</li>
                    </ul>
                </div>
                <div class="instrucciones">
                    <h4>4. Selecciona un punto de interés</h4>
                    <ul>
                        <li>Al hacer clic sobre cualquier punto de interés del mapa, se desplegará una descripción breve del lugar seleccionado (por ejemplo, su función o algún dato relevante).</li>
                        <li>Dentro de esta ventana emergente aparecerá un botón de acción que dirá “Cómo llegar”. Si decides presionar el botón, el sistema trazará una ruta desde tu punto de inicio hasta el destino seleccionado, mostrándote el camino más directo y claro.</li>
                    </ul>
                </div>
            </article>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

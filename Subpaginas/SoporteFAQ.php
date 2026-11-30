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
    <link rel="stylesheet" href="../Estilos/EstilosSoporte.css">
    <link rel="icon" href="../Imagenes/Icono.png" type="image/x-icon">
    <script src="../Scripts/verifRegular.js" defer></script>
    <title>Soporte/FAQ</title>
</head>
<body>
    <header>
        <nav id="nav">
            <ul class="nav_links">
                <li class="nav_item"><a href="../index.php" class="nav_link">Inicio</a></li>
                <li class="nav_item"><a href="mapaInteractivo.php" class="nav_link">Mapa interactivo</a></li>
                <li class="nav_item"><a href="puntosInteres.php" class="nav_link">Puntos de interés</a></li>
                <li class="nav_item"><a href="QuienesSomos.php" class="nav_link">¿Quiénes somos?</a></li>
                <li class="nav_item"><a href="SoporteFAQ.php" id="link_act" class="nav_link">Soporte/FAQ</a></li>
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
            <h1>SOPORTE/PREGUNTAS FRECUENTES</h1>
        </div>
        <section id="contIntr" class="cuadradoLat">
            <div id="textIntr">
                <h2 class="h2tileletr">Introducción</h2>
                <p>En esta sección hallarás respuestas rápidas a las preguntas más frecuentes sobre el uso de la plataforma OrientaTEC. Queremos asistirte a usar al máximo sus herramientas para que puedas ubicarte fácilmente en el campus, comprender cómo funciona el mapa interactivo y solucionar cualquier problema sin complicaciones. Antes de contactarnos directamente, te sugerimos mirar las preguntas siguientes. Es muy posible que aquí descubras la respuesta que requieres. Y si no es así, al final de la página podrás mandarnos tu pregunta, sugerencia o problema a través del formulario de contacto.</p>
            </div>
        </section>
        <section id="contPreguntas" class="cuadradoLat">
            <h2 class="h2tileletr">Preguntas Frecuentes</h2>
            <article>
                <h3>Escoge entre una pregunta y desplégala</h3>
                <div id="preguntas">
                    <details>
                        <summary>1. ¿Cómo puedo usar el mapa interactivo para encontrar un punto de interés?</summary>
                        <p>Usa el buscador poniendo el nombre del sitio que quieres o ve el mapa haciendo clic en los iconos para ver su información.</p>
                    </details>
                    <details>
                        <summary>2. ¿Cómo llego de un lugar a otro dentro del campus?</summary>
                        <p>El sistema de rutas te deja elegir el punto final para enseñar el camino mejor desde un lugar fijo de salida (la entrada de la escuela).</p>
                    </details>
                    <details>
                        <summary>3. ¿Puedo acceder a OrientaTEC desde mi celular?</summary>
                        <p>Sí, la plataforma funciona bien en celulares, tabletas y computadoras. Solo requieres de internet.</p>
                    </details>
                    <details>
                        <summary>4. ¿Qué hago si no encuentro un espacio en el mapa?</summary>
                        <p>Puedes usar el buscador con palabras clave o consultar las categorías del menú si no encuentras un lugar en el mapa. Si aún no aparece, repórtalo mediante el formulario de contacto para su posible adición al mapa. Recuerda que se pasa por una revisión para ver si ese sitio será añadido.</p>
                    </details>
                    <details>
                        <summary>5. ¿Qué significan los íconos en el mapa?</summary>
                        <p>Cada icono simboliza un lugar diferente (por ejemplo, salones, laboratorios, servicios generales, etc.). Puedes mover el cursor sobre este o darle un toque (en teléfonos o también en computadora) para ver el nombre y más detalles de este.</p>
                    </details>
                    <details>
                        <summary>6. ¿Cómo puedo saber cuál es la entrada principal de la escuela?</summary>
                        <p>La entrada principal está señalada claramente en el mapa con un ícono especial. Desde allí puedes calcular las rutas hacia cualquier lugar interesante disponible.</p>
                    </details>
                    <details>
                        <summary>7. ¿Qué hago si necesito ayuda para orientarme dentro de la escuela?</summary>
                        <p>Puedes ir a la caseta de vigilancia o usar la opción del mapa interactivo para que te ayude paso a paso. Recuerda que ese es el motivo de nuestra página.</p>
                    </details>
                    <details>
                        <summary>8. ¿Puedo marcar mis lugares favoritos dentro del mapa?</summary>
                        <p>En versiones nuevas, queremos poner la opción de guardar favoritos y cuentas. Ahora mismo, puedes ver cualquier lugar en el buscador tantas veces como necesites.</p>
                    </details>
                    <details>
                        <summary>9. ¿Hay horarios específicos para el acceso a ciertos espacios?</summary>
                        <p>Sí, algunos sitios como laboratorios, clínicas o zonas de oficinas tienen horarios fijos. Esta información se encuentra en su descripción dentro del mapa.</p>
                    </details>
                    <details>
                        <summary>10. ¿Cómo reporto un error o sugiero una mejora en el sitio?</summary>
                        <p>Al final de la página encontrarás un botón de formulario de sugerencias o reportes. Ahí puedes dejar tu mensaje y el equipo técnico se encargará de revisarlo.</p>
                    </details>
                </div>
            </article>
        </section>
        <section id="contFormSoport" class="cuadradoLat">
            <h2 class="h2tileletr">Soporte</h2>
            <p>Si después de leer nuestras Preguntas Frecuentes todavía tienes dudas, quieres decirnos sobre un error en el mapa o tienes una idea para mejorar la plataforma, puedes hacerlo con el formulario que te mostramos a continuación. Tu opinión es muy importante para continuar haciendo una herramienta útil, clara y fácil de usar para todos.</p>
            <p>Por favor, completa la información y nuestro equipo te responderá lo antes posible.</p>
            <article>
                <div id="partImg">
                    <h3>¡Dinos en qué podemos ayudarte!</h3>
                    <img src="../Imagenes/soporteFormularioImg.png" alt="Imagen de soporte">
                </div>
                <div id="partForm">
                    <form action="">
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" required>
                        <label for="correo">Correo electrónico:</label>
                        <input type="email" id="correo" name="correo" required>
                        <h4>Selecciona el tipo de asunto:</h4>
                        <div id="menuSolicitudes">
                            <div class="solicitudIndv">
                                <input type="radio" id="solicitud1" name="asunto" value="consulta" required checked>
                                <label for="solicitud1">Consulta</label>
                            </div>
                            <div class="solicitudIndv">
                                <input type="radio" id="solicitud2" name="asunto" value="sugerencia" required>
                                <label for="solicitud2">Sugerencia</label>
                            </div>
                            <div class="solicitudIndv">
                                <input type="radio" id="solicitud3" name="asunto" value="reporte" required>
                                <label for="solicitud3">Reporte de error</label>
                            </div>
                        </div>
                        <label for="mensaje">Mensaje:</label>
                        <textarea id="mensaje" name="mensaje" rows="3" placeholder="Me falló...." maxlength="80" required></textarea>
                        <input type="submit" value="Enviar nuestro mensaje" id="btnSubmitForm">
                        <script src="../Scripts/soporte.js"></script>
                    </form>
                </div>
            </article>
        </section>
    </main>
    <footer>
        <p>&copy; OrientaTEC 2025. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

# OrientaTEC

Plataforma web para orientarse dentro de la **Escuela Nacional de Medicina y Homeopatía (ENMH)**. Permite explorar un mapa interactivo del campus, consultar puntos de interés, calcular caminos entre lugares y contactar a soporte.

Proyecto académico desarrollado por estudiantes de la Escuela Superior de Cómputo.

## Funcionalidades

- **Mapa interactivo** del campus (Leaflet) con cálculo de rutas entre puntos.
- **Puntos de interés** por categoría (infraestructura y servicios, académico y administrativo, laboratorios, deporte y alimentos).
- **Calificación** de lugares por parte de usuarios registrados.
- **Cuentas de usuario**: registro, inicio de sesión, modo invitado y recuperación de contraseña.
- **Soporte y preguntas frecuentes**, con panel de administración para revisar consultas.
- Sección **Quiénes somos**.

## Tecnologías

- PHP (PDO, sesiones, `password_hash`)
- MySQL / MariaDB
- HTML, CSS y JavaScript
- [Leaflet](https://leafletjs.com/) para el mapa

## Estructura

```
index.php          Página de inicio
Subpaginas/        Páginas de la aplicación (PHP)
Subpaginas1/       Versiones estáticas en HTML
Datos/             Endpoints PHP (login, registro, puntos, rutas, soporte...)
Scripts/           JavaScript del lado del cliente
Estilos/           Hojas de estilo y fuentes
Imagenes/          Imágenes e iconos
ScriptsDB/         Scripts SQL de la base de datos
```

## Instalación local

Requisitos: PHP 8.1 o superior, MySQL o MariaDB.

1. Clona el repositorio.
2. Crea una base de datos e importa los scripts de `ScriptsDB/` en este orden:
   1. `creacionTablas.sql`
   2. `llenadoPuntos.sql`
   3. `llenadocaminos.sql`
   4. `coordenadas.sql`
3. Copia `config.example.php` a `config.php` y escribe los datos de tu base de datos.
4. Inicia el servidor desde la raíz del proyecto:

   ```bash
   php -S localhost:8000
   ```

5. Abre `http://localhost:8000`.

> `config.php` está en `.gitignore`: nunca subas credenciales al repositorio.

## Estado actual

- La recuperación de contraseña por correo depende de que el servidor tenga correo saliente configurado.
- La sección de puntos de interés no cuenta aún con todas las imágenes.

## Licencia

Pendiente de definir.

<?php
// Copia este archivo a config.php y escribe tus datos reales.
// config.php esta en .gitignore: nunca lo subas al repositorio.

return [
    'db' => [
        'host' => 'localhost',          // En InfinityFree: algo como sqlXXX.infinityfree.com
        'name' => 'nombre_base_datos',
        'user' => 'usuario_base_datos',
        'pass' => 'contrasena_base_datos',
    ],

    // URL publica del sitio, sin diagonal final (se usa en los enlaces de correo)
    'base_url' => 'https://tu-sitio.infinityfreeapp.com',

    // false = la recuperacion de contrasena por correo queda desactivada
    'correo_habilitado' => false,
];

<?php
// Las credenciales viven en config.php (raiz del proyecto), que NO se sube a git.
// Copia config.example.php a config.php y llena tus datos.

$rutaConfig = __DIR__ . '/../config.php';
if (!file_exists($rutaConfig)) {
    http_response_code(500);
    exit('Falta config.php. Copia config.example.php a config.php y configura la base de datos.');
}
$config = require $rutaConfig;

function conectarBD() {
    global $config;
    $db = $config['db'];

    $dns = "mysql:host={$db['host']};dbname={$db['name']};charset=utf8";

    try {
        $conn = new PDO($dns, $db['user'], $db['pass']);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (Exception $e) {
        return "Fallo conexión: " . $e->getMessage();
    }
}

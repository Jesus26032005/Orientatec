<?php
/*
    function conectarBD() {
        $dns= 'mysql:host=localhost;dbname=orientatec1;charset=utf8';
        $usuario = 'root';
        $contrasena = '';

        try {
            $conn = new PDO($dns, $usuario, $contrasena);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (Exception $e) {
            return "Fallo conexión: " . $e->getMessage();
        }
    }
*/
    function conectarBD() {
        $dns= '';
        $usuario = 'root';
        $contrasena = '';

        try {
            $conn = new PDO($dns, $usuario, $contrasena);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (Exception $e) {
            return "Fallo conexión: " . $e->getMessage();
        }
    }

?>
<?php
header('Content-Type: application/json');
require_once 'conexion.php';

function obtenerGrafo(PDO $conexionBaseDatos){
    $grafo = [];
    $sentenciaSQL = "SELECT id_inicio, id_final, distancia FROM CAMINO";
    $sentenciaEjecutora = $conexionBaseDatos->prepare($sentenciaSQL);
    $sentenciaEjecutora->execute();

    if ($sentenciaEjecutora == null) {
        return null;
    }

    while ($fila = $sentenciaEjecutora->fetch(PDO::FETCH_ASSOC)) {
        $inicio = $fila['id_inicio'];
        $fin = $fila['id_final'];
        $distancia = $fila['distancia'];
        $grafo[$inicio][$fin] = $distancia;
        $grafo[$fin][$inicio] = $distancia;
    }
    return $grafo;
}

function dijkstra(array $grafo, int $inicio, int $fin){
    if (isset($grafo[$inicio]) == false || isset($grafo[$fin]) == false) {
        return null;
    }

    $dist = [];
    $prev = [];
    $cola = [];

    foreach ($grafo as $nodo => $vecinos) {
        $dist[$nodo] = INF;
        $prev[$nodo] = null;
        $cola[$nodo] = INF;
    }

    $dist[$inicio] = 0;
    $cola[$inicio] = 0;

    while (!empty($cola)) {
        asort($cola);
        $actual = key($cola);
        unset($cola[$actual]);

        if (!isset($grafo[$actual]))
            continue;

        foreach ($grafo[$actual] as $vecino => $peso) {
            if (!isset($dist[$vecino])) {
                $dist[$vecino] = INF;
                $prev[$vecino] = null;
            }

            $alternativa = $dist[$actual] + $peso;
            if ($alternativa < $dist[$vecino]) {
                $dist[$vecino] = $alternativa;
                $prev[$vecino] = $actual;
                $cola[$vecino] = $alternativa;
            }
        }
    }

    $camino = [];
    $actual = $fin;

    if (isset($prev[$actual]) == false && $inicio !== $fin) {
        return null;
    }

    while (isset($prev[$actual])) {
        $camino[] = $actual;
        $actual = $prev[$actual];
    }
    $camino[] = $inicio;
    return array_reverse($camino);
}
function obtenerCoordenadasDePuntos(PDO $pdo, array $ids){
    $coordenadas = [];
    $sentenciasql = "SELECT id_punto, coordenada_x AS x, coordenada_y AS y FROM PUNTO_DE_INTERES WHERE id_punto = :idUnicoPunto";
    $stmt = $pdo->prepare($sentenciasql);

    foreach ($ids as $id) {
        $stmt->bindParam(':idUnicoPunto', $id, PDO::PARAM_INT);
        $stmt->execute();
        $fila = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $coordenadas[$fila[0]["id_punto"]] = ['x' => floatval($fila[0]['x']), 'y' => floatval($fila[0]['y'])];
    }
    ;
    return $coordenadas;}
function construirRutaFinal(array $caminoIDs, array $coordenadas){
    $rutaFinal = [];
    foreach ($caminoIDs as $id) {
        if (isset($coordenadas[$id])) {
            $rutaFinal[] = $coordenadas[$id];
        }
    }
    return $rutaFinal;}

function calcularInstrucciones(array $ruta){
    if (count($ruta) < 2)
        return ["No hay suficientes puntos para instrucciones."];
    $instrucciones = [];
    $n = count($ruta);
    $perspectiva = null;
    $acumRecto = 0;
    $acumTiempo = 0;
    $velocidad = 1.4;
    for ($i = 1; $i < $n; $i++) {
        $p1 = $ruta[$i - 1];
        $p2 = $ruta[$i];
        $dx = $p2['x'] - $p1['x'];
        $dy = $p2['y'] - $p1['y'];
        $dist = sqrt($dx * $dx + $dy * $dy);
        if ($dist == 0)
            continue;
        $anguloAbs = rad2deg(atan2($dy, $dx));
        if ($anguloAbs < 0)
            $anguloAbs += 360;
        if ($perspectiva === null) {
            $perspectiva = $anguloAbs;
            $acumRecto = $dist;
            $acumTiempo = $dist / $velocidad;
        } else {
            $diferencia = $anguloAbs - $perspectiva;
            while ($diferencia > 180)
                $diferencia -= 360;
            while ($diferencia < -180)
                $diferencia += 360;
            if (abs($diferencia) < 15) {
                $acumRecto += $dist;
                $acumTiempo += $dist / $velocidad;
            } else {
                if ($acumRecto > 0) {
                    $instrucciones[] = "Camina recto por " . round($acumRecto, 1) . " metros. Tiempo aproximado de recorrido: " . round($acumTiempo) . " s.";
                    $acumRecto = 0;
                    $acumTiempo = 0;
                }
                $tiempo = round($dist / $velocidad);
                if ($diferencia > 15 && $diferencia < 40) {
                    $instrucciones[] = "Gira levemente a la izquierda y avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                    $perspectiva += $diferencia;
                    if ($perspectiva < 0)
                        $perspectiva += 360;
                    if ($perspectiva >= 360)
                        $perspectiva -= 360;
                } else if ($diferencia < -15 && $diferencia > -40) {
                    $instrucciones[] = "Gira levemente a la derecha y avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                    $perspectiva += $diferencia;
                    if ($perspectiva < 0)
                        $perspectiva += 360;
                    if ($perspectiva >= 360)
                        $perspectiva -= 360;
                } else if ($diferencia >= 40 && $diferencia <= 170) {
                    $instrucciones[] = "Gira a la izquierda y avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                    $perspectiva += $diferencia;
                    if ($perspectiva < 0)
                        $perspectiva += 360;
                    if ($perspectiva >= 360)
                        $perspectiva -= 360;
                } else if ($diferencia <= -40 && $diferencia >= -170) {
                    $instrucciones[] = "Gira a la derecha y avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                    $perspectiva += $diferencia;
                    if ($perspectiva < 0)
                        $perspectiva += 360;
                    if ($perspectiva >= 360)
                        $perspectiva -= 360;
                } else if (abs($diferencia) > 170) {
                    $instrucciones[] = "Da vuelta en U y avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                    $perspectiva += $diferencia;
                    if ($perspectiva < 0)
                        $perspectiva += 360;
                    if ($perspectiva >= 360)
                        $perspectiva -= 360;
                } else {
                    $instrucciones[] = "Avanza " . round($dist, 1) . " metros. Tiempo aproximado de recorrido: $tiempo s.";
                }
            }
        }
    }
    if ($acumRecto > 0) {
        $instrucciones[] = "Camina recto por " . round($acumRecto, 1) . " metros. Tiempo aproximado de recorrido: " . round($acumTiempo) . " s.";
    }
    return $instrucciones;
}

$inicio = 1;
$fin = (int) ($_POST['id']);

if ($fin == null) {
    echo json_encode(['error' => 'ID de destino no válido']);
    exit;
}
$conexionBaseDatos = conectarBD();
$grafo = obtenerGrafo($conexionBaseDatos);
if ($grafo == null) {
    echo json_encode(['error' => 'Sin caminos registrados']);
    exit;
}

$caminoIDs = dijkstra($grafo, $inicio, $fin);
if ($caminoIDs == null) {
    echo json_encode(['error' => 'Falla en el algoritmo']);
    exit;
}

$coordenadas = obtenerCoordenadasDePuntos($conexionBaseDatos, $caminoIDs);
if ($coordenadas == null) {
    echo json_encode(['error' => 'Sin caminos registrados']);
    exit;
}
$rutaFinal = construirRutaFinal($caminoIDs, $coordenadas);
if ($rutaFinal == null) {
    echo json_encode(['error' => 'Sin caminos registrados']);
    exit;
}
$instrucciones = calcularInstrucciones($rutaFinal);
echo json_encode(['ruta' => $rutaFinal, 'instrucciones' => $instrucciones]);
?>
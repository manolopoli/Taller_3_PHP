<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $mensaje = $_POST['mensaje'];
    $fecha = date("Y-m-d H:i:s");

    $archivo = 'datos.json';

    // 1. Leer lo que ya existe en el archivo
    if (file_exists($archivo)) {
        $contenido_actual = file_get_contents($archivo);
        $array_datos = json_decode($contenido_actual, true);
    } else {
        $array_datos = [];
    }

    // 2. Crear el nuevo registro
    $nuevo_registro = [
        "nombre" => $nombre,
        "mensaje" => $mensaje,
        "fecha" => $fecha
    ];

    // 3. Añadir el nuevo registro al array
    $array_datos[] = $nuevo_registro;

    // 4. Guardar de nuevo en el archivo JSON
    if (file_put_contents($archivo, json_encode($array_datos, JSON_PRETTY_PRINT))) {
        echo "¡Gracias $nombre! Tu mensaje ha sido guardado.";
    } else {
        echo "Error al guardar el mensaje.";
    }
}
?>
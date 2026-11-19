<?php

// Este archivo solo procesa datos enviados desde el formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: equipos.php');
    exit;
}

// Incluimos la conexión con MariaDB.
require 'conexion.php';

// Recibimos los datos enviados por el formulario.
$nombre = trim($_POST['nombre'] ?? '');
$marca = trim($_POST['marca'] ?? '');
$estado = trim($_POST['estado'] ?? '');

// Verificamos que todos los campos estén completos.
if ($nombre === '' || $marca === '' || $estado === '') {
    exit(
        'Completa todos los campos. ' .
        '<a href="equipos.php">Volver</a>'
    );
}

// Verificamos la longitud de los datos.
// Usamos strlen() para no depender de extensiones adicionales.
if (
    strlen($nombre) > 100 ||
    strlen($marca) > 100 ||
    strlen($estado) > 50
) {
    exit(
        'Un campo supera la longitud permitida. ' .
        '<a href="equipos.php">Volver</a>'
    );
}

// Preparamos la consulta para guardar el equipo.
$consulta = mysqli_prepare(
    $conexion,
    'INSERT INTO equipos (nombre, marca, estado) VALUES (?, ?, ?)'
);

// Verificamos que la consulta se haya preparado correctamente.
if (!$consulta) {
    exit(
        'No fue posible preparar el registro. ' .
        '<a href="equipos.php">Volver</a>'
    );
}

// Los tres valores son texto.
// s = string
mysqli_stmt_bind_param(
    $consulta,
    'sss',
    $nombre,
    $marca,
    $estado
);

// Ejecutamos el INSERT.
if (!mysqli_stmt_execute($consulta)) {
    exit(
        'No fue posible guardar el registro: ' .
        mysqli_stmt_error($consulta) .
        ' <a href="equipos.php">Volver</a>'
    );
}

// Cerramos la consulta.
mysqli_stmt_close($consulta);

// Cerramos la conexión con MariaDB.
mysqli_close($conexion);

// Regresamos al módulo de equipos.
header('Location: equipos.php?guardado=1');
exit;
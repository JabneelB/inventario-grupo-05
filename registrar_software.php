<?php

// Este archivo recibe los datos enviados desde software.php.

// Solo permitimos que se ejecute mediante el formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: software.php');
    exit;
}

// Incluimos la conexión con MariaDB.
require 'conexion.php';

// Recibimos los datos del formulario.
$nombre = trim($_POST['nombre'] ?? '');
$version = trim($_POST['version'] ?? '');
$licencia = trim($_POST['licencia'] ?? '');
$id_equipo = trim($_POST['id_equipo'] ?? '');

// Verificamos que todos los campos estén completos.
if (
    $nombre === '' ||
    $version === '' ||
    $licencia === '' ||
    $id_equipo === ''
) {
    exit('Completa todos los campos.');
}

// Verificamos que el ID del equipo sea un número entero positivo.
if (!ctype_digit($id_equipo) || (int) $id_equipo < 1) {
    exit('El ID del equipo debe ser un número válido.');
}

// Convertimos el ID a número entero.
$id_equipo = (int) $id_equipo;

// Preparamos la consulta para insertar el nuevo software.
$consulta = mysqli_prepare(
    $conexion,
    "INSERT INTO software (nombre, version, licencia, id_equipo)
     VALUES (?, ?, ?, ?)"
);

// Verificamos que la consulta se haya preparado correctamente.
if (!$consulta) {
    exit('No fue posible preparar el registro.');
}

// Asociamos las variables con los signos ? de la consulta.
// s = texto
// i = número entero
mysqli_stmt_bind_param(
    $consulta,
    'sssi',
    $nombre,
    $version,
    $licencia,
    $id_equipo
);

// Ejecutamos la consulta y guardamos el registro.
if (!mysqli_stmt_execute($consulta)) {
    exit('No fue posible guardar el registro.');
}

// Cerramos la consulta.
mysqli_stmt_close($consulta);

// Cerramos la conexión con MariaDB.
mysqli_close($conexion);

// Regresamos a software.php.
header('Location: software.php?guardado=1');
exit;
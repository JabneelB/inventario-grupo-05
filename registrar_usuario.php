 <?php

// Este archivo recibe los datos enviados desde usuarios.php.

// Solo permite que se ejecute cuando el formulario envía datos por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: usuarios.php');
    exit;
}

// Incluye la conexión con MariaDB.
require 'conexion.php';

// Recibimos los datos del formulario.
$nombre = trim($_POST['nombre'] ?? '');
$rol = trim($_POST['rol'] ?? '');

// Verificamos que los campos no estén vacíos.
if ($nombre === '' || $rol === '') {
    exit('Completa todos los campos. <a href="usuarios.php">Volver</a>');
}

// Verificamos la longitud de los datos.
// strlen() viene incluido normalmente en PHP y no requiere extensiones adicionales.
if (strlen($nombre) > 100 || strlen($rol) > 100) {
    exit('El nombre o el rol supera la longitud permitida. <a href="usuarios.php">Volver</a>');
}

// Preparamos la consulta SQL.
// Los signos ? representan los valores que se enviarán a MariaDB.
$consulta = mysqli_prepare(
    $conexion,
    'INSERT INTO usuarios (nombre, rol) VALUES (?, ?)'
);

// Verificamos que la consulta se haya preparado correctamente.
if (!$consulta) {
    exit('No fue posible preparar el registro. <a href="usuarios.php">Volver</a>');
}

// Indicamos que nombre y rol son textos.
// s = string
mysqli_stmt_bind_param(
    $consulta,
    'ss',
    $nombre,
    $rol
);

// Ejecutamos el INSERT.
if (!mysqli_stmt_execute($consulta)) {
    exit(
        'No fue posible guardar el registro. ' .
        mysqli_stmt_error($consulta) .
        ' <a href="usuarios.php">Volver</a>'
    );
}

// Cerramos la consulta.
mysqli_stmt_close($consulta);

// Cerramos la conexión con MariaDB.
mysqli_close($conexion);

// Regresamos al módulo de usuarios.
header('Location: usuarios.php?guardado=1');
exit;
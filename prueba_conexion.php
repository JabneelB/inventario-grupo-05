<?php

$conexion = mysqli_connect(
    'localhost',
    'estudiante',
    'Clave123!',
    'inventario'
);

if (!$conexion) {
    die('ERROR: ' . mysqli_connect_error());
}

mysqli_set_charset($conexion, 'utf8mb4');

echo "<h1>¡JB INVENTORY CONECTADO!</h1>";
echo "<p>Apache está ejecutando PHP correctamente.</p>";
echo "<p>MariaDB está conectado correctamente.</p>";

?>
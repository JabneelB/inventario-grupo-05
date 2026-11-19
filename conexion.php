```php
<?php

// Datos de conexión a MariaDB.
$servidor = 'localhost';
$usuario_bd = 'estudiante';
$clave_bd = 'Clave123!';
$nombre_bd = 'inventario';

// Configuración de conexión.
mysqli_report(MYSQLI_REPORT_OFF);

$conexion = mysqli_connect(
    $servidor,
    $usuario_bd,
    $clave_bd,
    $nombre_bd
);

// Verificar conexión.
if (!$conexion) {
    exit('Error de conexión: ' . mysqli_connect_error());
}

// Codificación UTF-8.
mysqli_set_charset($conexion, 'utf8mb4');

?>
```
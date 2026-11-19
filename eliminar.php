<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
require 'conexion.php';

$tipo = $_POST['tipo'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$permitidos = [
    'equipo' => ['tabla' => 'equipos', 'campo' => 'id', 'destino' => 'equipos.php'],
    'usuario' => ['tabla' => 'usuarios', 'campo' => 'id_usuario', 'destino' => 'usuarios.php'],
    'software' => ['tabla' => 'software', 'campo' => 'id_software', 'destino' => 'software.php']
];

if (!isset($permitidos[$tipo]) || !$id || $id < 1) { header('Location: index.php'); exit; }
$config = $permitidos[$tipo];
$sql = 'DELETE FROM `'.$config['tabla'].'` WHERE `'.$config['campo'].'` = ?';
$stmt = mysqli_prepare($conexion, $sql);
if (!$stmt) { header('Location: '.$config['destino'].'?error=1'); exit; }
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) {
    // Por seguridad no se elimina en cascada ningún registro relacionado.
    header('Location: '.$config['destino'].'?error=1');
    exit;
}
header('Location: '.$config['destino'].'?eliminado=1');
exit;

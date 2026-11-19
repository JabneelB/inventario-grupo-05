<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
require 'conexion.php';

$tipo = $_POST['tipo'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: index.php'); exit; }

if ($tipo === 'equipo') {
    $nombre = trim($_POST['nombre'] ?? '');
    $marca = trim($_POST['marca'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    if ($nombre === '' || $marca === '' || $estado === '' || strlen($nombre)>100 || strlen($marca)>100 || strlen($estado)>50) {
        header('Location: editar_equipo.php?id='.$id.'&error=1'); exit;
    }
    $stmt = mysqli_prepare($conexion, 'UPDATE equipos SET nombre = ?, marca = ?, estado = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'sssi', $nombre, $marca, $estado, $id);
    $destino = 'equipos.php';
} elseif ($tipo === 'usuario') {
    $nombre = trim($_POST['nombre'] ?? '');
    $rol = trim($_POST['rol'] ?? '');
    if ($nombre === '' || $rol === '' || strlen($nombre)>100 || strlen($rol)>100) {
        header('Location: editar_usuario.php?id='.$id.'&error=1'); exit;
    }
    $stmt = mysqli_prepare($conexion, 'UPDATE usuarios SET nombre = ?, rol = ? WHERE id_usuario = ?');
    mysqli_stmt_bind_param($stmt, 'ssi', $nombre, $rol, $id);
    $destino = 'usuarios.php';
} elseif ($tipo === 'software') {
    $nombre = trim($_POST['nombre'] ?? '');
    $version = trim($_POST['version'] ?? '');
    $licencia = trim($_POST['licencia'] ?? '');
    $id_equipo = trim($_POST['id_equipo'] ?? '');
    if ($nombre === '' || $version === '' || $licencia === '' || !ctype_digit($id_equipo) || (int)$id_equipo < 1) {
        header('Location: editar_software.php?id='.$id.'&error=1'); exit;
    }
    $id_equipo = (int)$id_equipo;
    $stmt = mysqli_prepare($conexion, 'UPDATE software SET nombre = ?, version = ?, licencia = ?, id_equipo = ? WHERE id_software = ?');
    mysqli_stmt_bind_param($stmt, 'sssii', $nombre, $version, $licencia, $id_equipo, $id);
    $destino = 'software.php';
} else {
    header('Location: index.php'); exit;
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    header('Location: '.$destino.'?error=1'); exit;
}
header('Location: '.$destino.'?actualizado=1');
exit;

<?php
require 'conexion.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: usuarios.php?error=1'); exit; }
$stmt = mysqli_prepare($conexion, 'SELECT id_usuario, nombre, rol FROM usuarios WHERE id_usuario = ?');
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$usuario) { header('Location: usuarios.php?error=1'); exit; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Editar usuario | NEXSTOCK</title><link rel="stylesheet" href="css/estilos.css"></head>
<body><div class="app-layout"><?php $pagina_activa='usuarios'; require __DIR__.'/includes/sidebar.php'; ?><div class="main-area">
<div class="topbar"><div class="breadcrumb">NEXSTOCK / Usuarios / <strong>Editar</strong></div><div class="topbar-status"><span class="status-dot"></span> Sistema activo</div></div>
<main class="content"><div class="page-heading"><div><p class="eyebrow">Administración</p><h1>Editar usuario</h1><p>Actualiza los datos del usuario seleccionado.</p></div></div>
<section class="panel"><div class="panel-heading"><span class="panel-heading-icon">✎</span><div><h2>Datos del usuario #<?= (int)$usuario['id_usuario'] ?></h2><p>Modifica los campos y guarda los cambios.</p></div></div>
<form action="actualizar.php" method="post"><input type="hidden" name="tipo" value="usuario"><input type="hidden" name="id" value="<?= (int)$usuario['id_usuario'] ?>">
<div class="form-grid"><div class="form-field"><label for="nombre">Nombre completo</label><input id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($usuario['nombre'],ENT_QUOTES,'UTF-8') ?>" required></div><div class="form-field"><label for="rol">Rol</label><input id="rol" name="rol" maxlength="100" value="<?= htmlspecialchars($usuario['rol'],ENT_QUOTES,'UTF-8') ?>" required></div></div>
<div class="edit-actions"><button type="submit">Guardar cambios</button><a class="btn-secondary" href="usuarios.php">Cancelar</a></div></form></section>
<div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div></main></div></div></body></html>

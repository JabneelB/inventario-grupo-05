<?php
require 'conexion.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: software.php?error=1'); exit; }
$stmt = mysqli_prepare($conexion, 'SELECT id_software, nombre, version, licencia, id_equipo FROM software WHERE id_software = ?');
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$programa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$programa) { header('Location: software.php?error=1'); exit; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Editar software | NEXSTOCK</title><link rel="stylesheet" href="css/estilos.css"></head>
<body><div class="app-layout"><?php $pagina_activa='software'; require __DIR__.'/includes/sidebar.php'; ?><div class="main-area">
<div class="topbar"><div class="breadcrumb">NEXSTOCK / Software / <strong>Editar</strong></div><div class="topbar-status"><span class="status-dot"></span> Sistema activo</div></div>
<main class="content"><div class="page-heading"><div><p class="eyebrow">Aplicaciones y licencias</p><h1>Editar software</h1><p>Actualiza la información del programa seleccionado.</p></div></div>
<section class="panel"><div class="panel-heading"><span class="panel-heading-icon">✎</span><div><h2>Datos del software #<?= (int)$programa['id_software'] ?></h2><p>Modifica los campos y guarda los cambios.</p></div></div>
<form action="actualizar.php" method="post"><input type="hidden" name="tipo" value="software"><input type="hidden" name="id" value="<?= (int)$programa['id_software'] ?>">
<div class="form-grid">
<div class="form-field"><label for="nombre">Nombre del software</label><input id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($programa['nombre'],ENT_QUOTES,'UTF-8') ?>" required></div>
<div class="form-field"><label for="version">Versión</label><input id="version" name="version" maxlength="50" value="<?= htmlspecialchars($programa['version'],ENT_QUOTES,'UTF-8') ?>" required></div>
<div class="form-field"><label for="licencia">Licencia</label><input id="licencia" name="licencia" maxlength="100" value="<?= htmlspecialchars($programa['licencia'],ENT_QUOTES,'UTF-8') ?>" required></div>
<div class="form-field"><label for="id_equipo">ID del equipo</label><input id="id_equipo" name="id_equipo" type="number" min="1" value="<?= (int)$programa['id_equipo'] ?>" required></div>
</div><div class="edit-actions"><button type="submit">Guardar cambios</button><a class="btn-secondary" href="software.php">Cancelar</a></div></form></section>
<div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div></main></div></div></body></html>

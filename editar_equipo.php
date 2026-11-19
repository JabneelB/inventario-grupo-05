<?php
require 'conexion.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: equipos.php?error=1'); exit; }
$stmt = mysqli_prepare($conexion, 'SELECT id, nombre, marca, estado FROM equipos WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$equipo = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$equipo) { header('Location: equipos.php?error=1'); exit; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Editar equipo | NEXSTOCK</title><link rel="stylesheet" href="css/estilos.css"></head>
<body><div class="app-layout"><?php $pagina_activa='equipos'; require __DIR__.'/includes/sidebar.php'; ?><div class="main-area">
<div class="topbar"><div class="breadcrumb">NEXSTOCK / Equipos / <strong>Editar</strong></div><div class="topbar-status"><span class="status-dot"></span> Sistema activo</div></div>
<main class="content">
<div class="page-heading"><div><p class="eyebrow">Gestión de activos</p><h1>Editar equipo</h1><p>Actualiza la información del equipo seleccionado.</p></div></div>
<section class="panel"><div class="panel-heading"><span class="panel-heading-icon">✎</span><div><h2>Datos del equipo #<?= (int)$equipo['id'] ?></h2><p>Modifica los campos y guarda los cambios.</p></div></div>
<form action="actualizar.php" method="post">
<input type="hidden" name="tipo" value="equipo"><input type="hidden" name="id" value="<?= (int)$equipo['id'] ?>">
<div class="form-grid">
<div class="form-field"><label for="nombre">Nombre del equipo</label><input id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($equipo['nombre'],ENT_QUOTES,'UTF-8') ?>" required></div>
<div class="form-field"><label for="marca">Marca</label><input id="marca" name="marca" maxlength="100" value="<?= htmlspecialchars($equipo['marca'],ENT_QUOTES,'UTF-8') ?>" required></div>
<div class="form-field full"><label for="estado">Estado</label><select id="estado" name="estado" required>
<?php foreach (['Activo','En mantenimiento','Inactivo','Dañado'] as $estado): ?><option value="<?= htmlspecialchars($estado,ENT_QUOTES,'UTF-8') ?>" <?= strcasecmp($equipo['estado'],$estado)===0?'selected':'' ?>><?= htmlspecialchars($estado,ENT_QUOTES,'UTF-8') ?></option><?php endforeach; ?>
<?php if (!in_array($equipo['estado'],['Activo','En mantenimiento','Inactivo','Dañado'],true)): ?><option selected value="<?= htmlspecialchars($equipo['estado'],ENT_QUOTES,'UTF-8') ?>"><?= htmlspecialchars($equipo['estado'],ENT_QUOTES,'UTF-8') ?></option><?php endif; ?>
</select></div></div>
<div class="edit-actions"><button type="submit">Guardar cambios</button><a class="btn-secondary" href="equipos.php">Cancelar</a></div>
</form></section>
<div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div></main></div></div></body></html>

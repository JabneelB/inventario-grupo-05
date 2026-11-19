<?php
require 'conexion.php';

$filtro_estado = trim($_GET['estado'] ?? '');
$estados_resultado = mysqli_query($conexion, "SELECT DISTINCT estado FROM equipos WHERE estado IS NOT NULL AND estado <> '' ORDER BY estado");
if (!$estados_resultado) { exit('No fue posible cargar los estados.'); }

if ($filtro_estado !== '') {
    $consulta = mysqli_prepare($conexion, 'SELECT * FROM equipos WHERE estado = ? ORDER BY id DESC');
    mysqli_stmt_bind_param($consulta, 's', $filtro_estado);
    mysqli_stmt_execute($consulta);
    $resultado = mysqli_stmt_get_result($consulta);
} else {
    $resultado = mysqli_query($conexion, 'SELECT * FROM equipos ORDER BY id DESC');
}
if (!$resultado) { exit('No fue posible consultar los registros.'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Equipos | NEXSTOCK</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-layout">
    <?php $pagina_activa = 'equipos'; require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="main-area">
        <div class="topbar">
            <div class="breadcrumb">NEXSTOCK <span>/</span> <strong>Equipos</strong></div>
            <div class="topbar-status"><span class="status-dot"></span> Sistema activo</div>
        </div>
        <main class="content">
            <div class="page-heading">
                <div><p class="eyebrow">Gestión de activos</p><h1>Equipos</h1><p>Registra, actualiza y consulta los equipos informáticos.</p></div>
                <div class="date-chip">▣ Módulo de equipos</div>
            </div>
            <?php if (isset($_GET['guardado'])): ?><p class="aviso">✓ Equipo registrado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['actualizado'])): ?><p class="aviso">✓ Equipo actualizado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['eliminado'])): ?><p class="aviso">✓ Equipo eliminado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['error'])): ?><p class="error">No se pudo completar la operación. Si el equipo tiene software asociado, elimina o reasigna primero esos registros.</p><?php endif; ?>

            <section class="panel">
                <div class="panel-heading">
                    <span class="panel-heading-icon">＋</span>
                    <div><h2>Registrar equipo</h2><p>Completa los datos para agregar un nuevo equipo.</p></div>
                </div>
                <form action="registrar_equipo.php" method="post">
                    <div class="form-grid">
                        <div class="form-field"><label for="nombre">Nombre del equipo</label><input id="nombre" name="nombre" type="text" maxlength="100" placeholder="Ej. Computadora de escritorio" required></div>
                        <div class="form-field"><label for="marca">Marca</label><input id="marca" name="marca" type="text" maxlength="100" placeholder="Ej. Dell, HP, Lenovo" required></div>
                        <div class="form-field full"><label for="estado">Estado</label>
                            <select id="estado" name="estado" required>
                                <option value="">Selecciona un estado</option>
                                <option value="Activo">Activo</option>
                                <option value="En mantenimiento">En mantenimiento</option>
                                <option value="Inactivo">Inactivo</option>
                                <option value="Dañado">Dañado</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions"><button type="submit">＋ Guardar equipo</button></div>
                </form>
            </section>

            <section class="panel table-panel">
                <div class="panel-heading">
                    <span class="panel-heading-icon">▤</span>
                    <div><h2>Registros de equipos</h2><p>Listado de equipos almacenados en el sistema.</p></div>
                </div>
                <div class="toolbar-row">
                    <form class="filter-form" method="get" action="equipos.php">
                        <div class="form-field">
                            <label for="filtro_estado">Filtrar por estado</label>
                            <select id="filtro_estado" name="estado">
                                <option value="">Todos los estados</option>
                                <?php while ($estado_fila = mysqli_fetch_assoc($estados_resultado)): ?>
                                    <option value="<?= htmlspecialchars($estado_fila['estado'], ENT_QUOTES, 'UTF-8') ?>" <?= $filtro_estado === $estado_fila['estado'] ? 'selected' : '' ?>><?= htmlspecialchars($estado_fila['estado'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit">Aplicar filtro</button>
                        <a class="btn-secondary" href="equipos.php">Limpiar</a>
                    </form>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>ID</th><th>Nombre</th><th>Marca</th><th>Estado</th><th>Acciones</th></tr></thead>
                        <tbody>
                        <?php if (mysqli_num_rows($resultado) > 0): ?>
                            <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$fila['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$fila['marca'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="status-badge" data-status="<?= htmlspecialchars(strtolower($fila['estado']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$fila['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><div class="action-cell">
                                    <a class="btn-small" href="editar_equipo.php?id=<?= (int)$fila['id'] ?>">Editar</a>
                                    <form class="inline-form" action="eliminar.php" method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este equipo? Esta acción no se puede deshacer.');">
                                        <input type="hidden" name="tipo" value="equipo">
                                        <input type="hidden" name="id" value="<?= (int)$fila['id'] ?>">
                                        <button class="btn-small btn-danger" type="submit">Eliminar</button>
                                    </form>
                                </div></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="empty-state">No hay equipos para el filtro seleccionado.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div>
        </main>
    </div>
</div>
</body>
</html>

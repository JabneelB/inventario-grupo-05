<?php
require 'conexion.php';
$resultado = mysqli_query($conexion, "SELECT * FROM software ORDER BY id_software DESC");
if (!$resultado) { exit('No fue posible consultar los registros de software.'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Software | NEXSTOCK</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-layout">
    <?php $pagina_activa = 'software'; require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="main-area">
        <div class="topbar"><div class="breadcrumb">NEXSTOCK <span>/</span> <strong>Software</strong></div><div class="topbar-status"><span class="status-dot"></span> Sistema activo</div></div>
        <main class="content">
            <div class="page-heading"><div><p class="eyebrow">Aplicaciones y licencias</p><h1>Software</h1><p>Administra los programas, versiones y licencias asociados a tus equipos.</p></div><div class="date-chip">▤ Módulo de software</div></div>
            <?php if (isset($_GET['guardado'])): ?><p class="aviso">✓ Software registrado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['actualizado'])): ?><p class="aviso">✓ Software actualizado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['eliminado'])): ?><p class="aviso">✓ Registro de software eliminado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['error'])): ?><p class="error">No se pudo completar la operación. Verifica los datos e inténtalo nuevamente.</p><?php endif; ?>

            <section class="panel">
                <div class="panel-heading"><span class="panel-heading-icon">＋</span><div><h2>Registrar software</h2><p>Completa la información del programa que deseas registrar.</p></div></div>
                <form action="registrar_software.php" method="post">
                    <div class="form-grid">
                        <div class="form-field"><label for="nombre">Nombre del software</label><input id="nombre" name="nombre" type="text" maxlength="100" placeholder="Ej. Microsoft Office" required></div>
                        <div class="form-field"><label for="version">Versión</label><input id="version" name="version" type="text" maxlength="50" placeholder="Ej. 2024, Microsoft 365" required></div>
                        <div class="form-field"><label for="licencia">Licencia</label><input id="licencia" name="licencia" type="text" maxlength="100" placeholder="Tipo o código de licencia" required></div>
                        <div class="form-field"><label for="id_equipo">ID del equipo</label><input id="id_equipo" name="id_equipo" type="number" min="1" placeholder="Identificador del equipo" required></div>
                    </div>
                    <div class="form-actions"><button type="submit">＋ Guardar software</button></div>
                </form>
            </section>

            <section class="panel table-panel">
                <div class="panel-heading"><span class="panel-heading-icon">▤</span><div><h2>Registros de software</h2><p>Listado de programas y licencias almacenados.</p></div></div>
                <div class="table-wrap"><table>
                    <thead><tr><th>ID</th><th>Nombre</th><th>Versión</th><th>Licencia</th><th>ID Equipo</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($resultado) > 0): ?>
                        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$fila['id_software'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['version'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['licencia'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['id_equipo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><div class="action-cell">
                                <a class="btn-small" href="editar_software.php?id=<?= (int)$fila['id_software'] ?>">Editar</a>
                                <form class="inline-form" action="eliminar.php" method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este registro de software?');">
                                    <input type="hidden" name="tipo" value="software"><input type="hidden" name="id" value="<?= (int)$fila['id_software'] ?>">
                                    <button class="btn-small btn-danger" type="submit">Eliminar</button>
                                </form>
                            </div></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?><tr><td colspan="6" class="empty-state">Todavía no hay software registrado.</td></tr><?php endif; ?>
                    </tbody>
                </table></div>
            </section>
            <div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div>
        </main>
    </div>
</div>
</body>
</html>

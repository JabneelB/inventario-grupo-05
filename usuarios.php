<?php
require 'conexion.php';
$resultado = mysqli_query($conexion, 'SELECT * FROM usuarios ORDER BY id_usuario DESC');
if (!$resultado) { exit('No fue posible consultar los registros.'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios | NEXSTOCK</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-layout">
    <?php $pagina_activa = 'usuarios'; require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="main-area">
        <div class="topbar"><div class="breadcrumb">NEXSTOCK <span>/</span> <strong>Usuarios</strong></div><div class="topbar-status"><span class="status-dot"></span> Sistema activo</div></div>
        <main class="content">
            <div class="page-heading"><div><p class="eyebrow">Administración</p><h1>Usuarios</h1><p>Registra, actualiza y administra los usuarios y sus roles.</p></div><div class="date-chip">♙ Módulo de usuarios</div></div>
            <?php if (isset($_GET['guardado'])): ?><p class="aviso">✓ Usuario registrado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['actualizado'])): ?><p class="aviso">✓ Usuario actualizado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['eliminado'])): ?><p class="aviso">✓ Usuario eliminado correctamente.</p><?php endif; ?>
            <?php if (isset($_GET['error'])): ?><p class="error">No se pudo completar la operación. Verifica el registro e inténtalo nuevamente.</p><?php endif; ?>

            <section class="panel">
                <div class="panel-heading"><span class="panel-heading-icon">＋</span><div><h2>Registrar usuario</h2><p>Completa los datos para agregar un nuevo usuario.</p></div></div>
                <form action="registrar_usuario.php" method="post">
                    <div class="form-grid">
                        <div class="form-field"><label for="nombre">Nombre completo</label><input id="nombre" name="nombre" type="text" maxlength="100" placeholder="Escribe el nombre del usuario" required></div>
                        <div class="form-field"><label for="rol">Rol</label><input id="rol" name="rol" type="text" maxlength="100" placeholder="Ej. Administrador, Técnico" required></div>
                    </div>
                    <div class="form-actions"><button type="submit">＋ Guardar usuario</button></div>
                </form>
            </section>

            <section class="panel table-panel">
                <div class="panel-heading"><span class="panel-heading-icon">▤</span><div><h2>Registros de usuarios</h2><p>Listado de usuarios almacenados en el sistema.</p></div></div>
                <div class="table-wrap"><table>
                    <thead><tr><th>ID</th><th>Nombre</th><th>Rol</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($resultado) > 0): ?>
                        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$fila['id_usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$fila['rol'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><div class="action-cell">
                                <a class="btn-small" href="editar_usuario.php?id=<?= (int)$fila['id_usuario'] ?>">Editar</a>
                                <form class="inline-form" action="eliminar.php" method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario? Esta acción no se puede deshacer.');">
                                    <input type="hidden" name="tipo" value="usuario"><input type="hidden" name="id" value="<?= (int)$fila['id_usuario'] ?>">
                                    <button class="btn-small btn-danger" type="submit">Eliminar</button>
                                </form>
                            </div></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?><tr><td colspan="4" class="empty-state">Todavía no hay usuarios registrados.</td></tr><?php endif; ?>
                    </tbody>
                </table></div>
            </section>
            <div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div>
        </main>
    </div>
</div>
</body>
</html>

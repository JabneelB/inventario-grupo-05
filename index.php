<?php
require 'conexion.php';

// Totales para las tarjetas del panel principal.
function contar_registros($conexion, $tabla) {
    $tablas_permitidas = ['usuarios', 'equipos', 'software'];
    if (!in_array($tabla, $tablas_permitidas, true)) {
        return 0;
    }
    $consulta = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM `$tabla`");
    if (!$consulta) {
        return 0;
    }
    $fila = mysqli_fetch_assoc($consulta);
    return (int) ($fila['total'] ?? 0);
}

$total_usuarios = contar_registros($conexion, 'usuarios');
$total_equipos = contar_registros($conexion, 'equipos');
$total_software = contar_registros($conexion, 'software');

$pagina_activa = 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inicio | NEXSTOCK</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="app-layout">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="main-area">
        <div class="topbar">
            <div class="breadcrumb">NEXSTOCK <span aria-hidden="true"> / </span> <strong>Inicio</strong></div>
            <div class="topbar-status"><span class="status-dot"></span> Sistema activo</div>
        </div>

        <main class="content">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Resumen general</p>
                    <h1>Panel de control</h1>
                    <p>Bienvenido. Aquí puedes consultar y administrar la información de tu inventario.</p>
                </div>
                <div class="date-chip">◆ Gestión de inventario</div>
            </div>

            <section class="stats-grid" aria-label="Resumen de registros">
                <article class="stat-card">
                    <div class="stat-icon blue">▣</div>
                    <div><span class="stat-label">Equipos registrados</span><strong class="stat-number"><?= $total_equipos ?></strong></div>
                </article>
                <article class="stat-card">
                    <div class="stat-icon violet">♙</div>
                    <div><span class="stat-label">Usuarios registrados</span><strong class="stat-number"><?= $total_usuarios ?></strong></div>
                </article>
                <article class="stat-card">
                    <div class="stat-icon green">▤</div>
                    <div><span class="stat-label">Programas registrados</span><strong class="stat-number"><?= $total_software ?></strong></div>
                </article>
            </section>

            <div class="section-title">
                <h2>Módulos del sistema</h2>
                <span>Selecciona una sección para comenzar</span>
            </div>

            <section class="module-grid">
                <a class="module-card" href="equipos.php">
                    <div class="module-icon">▣</div>
                    <h3>Equipos</h3>
                    <p>Registra y consulta los equipos informáticos del inventario.</p>
                    <span class="module-action">Abrir módulo <span aria-hidden="true">→</span></span>
                </a>
                <a class="module-card" href="usuarios.php">
                    <div class="module-icon">♙</div>
                    <h3>Usuarios</h3>
                    <p>Administra los usuarios y sus roles dentro del sistema.</p>
                    <span class="module-action">Abrir módulo <span aria-hidden="true">→</span></span>
                </a>
                <a class="module-card" href="software.php">
                    <div class="module-icon">▤</div>
                    <h3>Software</h3>
                    <p>Consulta los programas, versiones y licencias registradas.</p>
                    <span class="module-action">Abrir módulo <span aria-hidden="true">→</span></span>
                </a>
            </section>

            <div class="footer-note">NEXSTOCK · Sistema de Gestión de Inventarios · Panel de administración</div>
        </main>
    </div>
</div>
</body>
</html>

<?php
// Navegación compartida del sistema. Define $pagina_activa antes de incluir este archivo.
$pagina_activa = $pagina_activa ?? 'inicio';
?>
<aside class="sidebar">
    <a class="brand" href="index.php">
        <span class="brand-mark">NX</span>
        <span>
            <span class="brand-name">NEXSTOCK</span>
            <span class="brand-caption">Sistema de Gestión de Inventarios</span>
        </span>
    </a>

    <div class="nav-label">Menú principal</div>
    <nav class="sidebar-nav" aria-label="Navegación principal">
        <a class="nav-link <?= $pagina_activa === 'inicio' ? 'active' : '' ?>" href="index.php">
            <span class="nav-icon">⌂</span> Inicio
        </a>
        <a class="nav-link <?= $pagina_activa === 'equipos' ? 'active' : '' ?>" href="equipos.php">
            <span class="nav-icon">▣</span> Equipos
        </a>
        <a class="nav-link <?= $pagina_activa === 'usuarios' ? 'active' : '' ?>" href="usuarios.php">
            <span class="nav-icon">♙</span> Usuarios
        </a>
        <a class="nav-link <?= $pagina_activa === 'software' ? 'active' : '' ?>" href="software.php">
            <span class="nav-icon">▤</span> Software
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="admin-card">
            <span class="admin-avatar">AD</span>
            <span>
                <span class="admin-name">Administrador</span>
                <span class="admin-role">Panel de control</span>
            </span>
        </div>
    </div>
</aside>

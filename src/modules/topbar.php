<?php
/* Requiere: $title (última miga del breadcrumb) */
$usuario_top = $_SESSION['usuario'] ?? ['nombre' => 'Administrador', 'rol' => 'administrador'];
$etiquetas_rol_top = ['administrador' => 'Administrador del Sistema'];
$rol_top = $etiquetas_rol_top[$usuario_top['rol'] ?? ''] ?? ucfirst((string) ($usuario_top['rol'] ?? ''));
?>
<header class="topbar">
    <button id="sidebar-open" type="button" class="icon-btn menu-btn" aria-label="Abrir menú" aria-controls="sidebar" aria-expanded="false">
        <i class="fi fi-rr-menu-burger" aria-hidden="true"></i>
    </button>

    <nav class="breadcrumb" aria-label="Ruta">
        <ol>
            <li>Sendero Digital</li>
            <li aria-current="page"><?= htmlspecialchars($title) ?></li>
        </ol>
    </nav>

    <div class="topbar-actions">
        <form class="search" role="search" action="<?= url('/src/pages/clientes.php') ?>" method="get">
            <i class="fi fi-rr-search" aria-hidden="true"></i>
            <input type="search" name="q" placeholder="Buscar estudiante o pago..." aria-label="Buscar estudiante o pago">
        </form>
        <button type="button" class="icon-btn" aria-label="Notificaciones">
            <i class="fi fi-rr-bell" aria-hidden="true"></i>
        </button>
        <details class="user-menu">
            <summary class="avatar avatar-sm user-menu-btn" aria-label="Menú de usuario" title="<?= htmlspecialchars($usuario_top['nombre']) ?>">
                <i class="fi fi-rr-user" aria-hidden="true"></i>
            </summary>
            <div class="user-dropdown" role="menu">
                <div class="user-dropdown-head">
                    <p class="user-name"><?= htmlspecialchars($usuario_top['nombre']) ?></p>
                    <p class="user-role"><?= htmlspecialchars($rol_top) ?></p>
                </div>
                <form method="post" action="<?= url('/src/controllers/AuthController.php') ?>">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <input type="hidden" name="accion" value="logout">
                    <button type="submit" class="user-dropdown-logout" role="menuitem">
                        <i class="fi fi-rr-sign-out-alt" aria-hidden="true"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>

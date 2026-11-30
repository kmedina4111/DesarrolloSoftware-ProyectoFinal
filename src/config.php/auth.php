<?php
/* Guardia de sesión: comprueba el usuario autenticado y protege las páginas y controladores del panel. */
require_once __DIR__ . '/app.php';

function usuario_actual(): ?array
{
    $u = $_SESSION['usuario'] ?? null;
    return is_array($u) && isset($u['id'], $u['nombre'], $u['rol']) ? $u : null;
}

function exigir_login(): void
{
    if (!usuario_actual()) {
        header('Location: ' . url('/index.php'), true, 303);
        exit;
    }
}

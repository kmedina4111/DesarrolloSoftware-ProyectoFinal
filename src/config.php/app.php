<?php
/* Arranque común: sesión, token CSRF, mensajes flash y redirección.
   Se incluye al inicio de cada página y de cada controlador, antes de cualquier salida HTML. */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}

// CSRF: cada formulario POST lleva un input hidden "csrf" con el valor de csrf_token()
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_valido(): bool
{
    return is_string($_POST['csrf'] ?? null) && hash_equals(csrf_token(), $_POST['csrf']);
}

// Mensaje de una sola lectura para mostrar tras un redirect. $old = datos del formulario a recuperar si hubo error.
function flash(string $tipo, string $msg, ?array $old = null): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg, 'old' => $old];
}

function flash_leer(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Vuelve a $pagina conservando sus filtros (?q=...&pagina=...) si el POST vino desde ella
function volver(string $pagina): never
{
    $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '');
    $query = ($ref['path'] ?? '') === $pagina && isset($ref['query']) ? '?' . $ref['query'] : '';
    header('Location: ' . $pagina . $query, true, 303);
    exit;
}

// Solo POST con token válido; si no, vuelve a la página con un error
function exigir_post(string $pagina): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') volver($pagina);
    // Si el envío supera post_max_size, PHP descarta todo $_POST (incluido el token): avisar del tamaño, no de la sesión
    if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('error', 'El envío es demasiado grande. El comprobante no puede pesar más de 5 MB.');
        volver($pagina);
    }
    if (!csrf_valido()) {
        flash('error', 'La sesión expiró. Vuelve a intentarlo.');
        volver($pagina);
    }
}

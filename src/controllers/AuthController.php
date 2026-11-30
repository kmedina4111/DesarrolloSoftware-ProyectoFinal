<?php
/* Controlador de autenticación: acciones POST "login" y "logout" protegidas con CSRF. */
require_once __DIR__ . '/../config.php/app.php';
require_once __DIR__ . '/../connection/connection.php';
require_once __DIR__ . '/../models/list/usuarios.php';
require_once __DIR__ . '/../models/update/usuarios.php';

const PAGINA_LOGIN = BASE . '/index.php';
const PAGINA_DASHBOARD = BASE . '/src/pages/overview.php';
const ERROR_LOGIN = 'Correo o contraseña incorrectos.';

exigir_post(PAGINA_LOGIN);

$accion = is_string($_POST['accion'] ?? null) ? $_POST['accion'] : '';

if ($accion === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: ' . PAGINA_LOGIN, true, 303);
    exit;
}

if ($accion === 'login') {
    $correo = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($correo === '' || $password === '') {
        flash('error', ERROR_LOGIN, ['email' => $correo]);
        volver(PAGINA_LOGIN);
    }

    $db = db();
    $usuario = usuarios_buscar_por_correo($db, $correo);
    $password_ok = password_verify($password, $usuario ? $usuario['password_hash'] : USUARIOS_HASH_FICTICIO);

    if (!$usuario || !(bool) $usuario['activo'] || !$password_ok) {
        flash('error', ERROR_LOGIN, ['email' => $correo]);
        volver(PAGINA_LOGIN);
    }

    if (password_needs_rehash($usuario['password_hash'], USUARIOS_HASH_ALGO, USUARIOS_HASH_OPCIONES)) {
        usuarios_actualizar_password($db, (int) $usuario['id'], usuarios_hash($password));
    }

    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['usuario'] = [
        'id'     => (int) $usuario['id'],
        'nombre' => $usuario['nombre'],
        'rol'    => $usuario['rol'],
    ];

    header('Location: ' . PAGINA_DASHBOARD, true, 303);
    exit;
}

volver(PAGINA_LOGIN);

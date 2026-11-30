<?php
/* Script CLI para crear un administrador inicial.
   Uso: php scripts/crear-admin.php "Nombre" correo@x.com 'contraseña' */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../src/connection/connection.php';
require_once __DIR__ . '/../src/models/list/usuarios.php';
require_once __DIR__ . '/../src/models/add/usuarios.php';

if ($argc < 4) {
    fwrite(STDERR, "Uso: php scripts/crear-admin.php \"Nombre\" correo@ejemplo.com 'contraseña'\n");
    exit(1);
}

$nombre = trim($argv[1]);
$correo = trim($argv[2]);
$password = $argv[3];

if ($nombre === '' || mb_strlen($nombre) > 120) {
    fwrite(STDERR, "Error: el nombre es obligatorio y no puede superar 120 caracteres.\n");
    exit(1);
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 120) {
    fwrite(STDERR, "Error: ingresa un correo electrónico válido.\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Error: la contraseña debe tener al menos 8 caracteres.\n");
    exit(1);
}

$db = db();

if (usuarios_buscar_por_correo($db, $correo) !== null) {
    fwrite(STDERR, "Error: ya existe un usuario registrado con el correo {$correo}.\n");
    exit(1);
}

try {
    $id = usuarios_crear($db, $nombre, $correo, usuarios_hash($password));
    fwrite(STDOUT, "Administrador creado correctamente (ID {$id}): {$nombre} <{$correo}>\n");
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? null) === 1062) {
        fwrite(STDERR, "Error: ya existe un usuario registrado con el correo {$correo}.\n");
        exit(1);
    }
    fwrite(STDERR, 'Error de base de datos: ' . $e->getMessage() . "\n");
    exit(1);
}

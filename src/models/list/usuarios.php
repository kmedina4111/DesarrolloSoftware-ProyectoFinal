<?php
/* Modelo: lectura de usuarios del panel (tabla usuarios). */

// Algoritmo y coste fijos para todas las contraseñas: el coste de PASSWORD_DEFAULT cambia según la versión de PHP
// (10 en PHP 8.3, 12 desde 8.4) y eso haría que el hash ficticio del login tarde distinto que los reales.
const USUARIOS_HASH_ALGO = PASSWORD_BCRYPT;
const USUARIOS_HASH_OPCIONES = ['cost' => 12];
// Hash de una contraseña aleatoria con el mismo coste: el login lo verifica cuando el correo no existe,
// para que el tiempo de respuesta no revele qué correos están registrados.
const USUARIOS_HASH_FICTICIO = '$2y$12$0NSNf1wY/khP09kI43obnuQJxezuxawCmJ0QnixVizRmJfn5hPsBS';

function usuarios_hash(string $password): string
{
    return password_hash($password, USUARIOS_HASH_ALGO, USUARIOS_HASH_OPCIONES);
}

function usuarios_buscar_por_correo(PDO $db, string $correo): ?array
{
    $st = $db->prepare('SELECT id, nombre, correo, password_hash, rol, activo FROM usuarios WHERE correo = ? LIMIT 1');
    $st->execute([$correo]);
    return $st->fetch() ?: null;
}

function usuarios_buscar(PDO $db, int $id): ?array
{
    $st = $db->prepare('SELECT id, nombre, correo, rol, activo FROM usuarios WHERE id = ? LIMIT 1');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

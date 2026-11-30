<?php
/* Modelo: alta de usuarios del panel. Lanza PDOException 1062 si el correo ya existe. */

function usuarios_crear(PDO $db, string $nombre, string $correo, string $password_hash, string $rol = 'administrador'): int
{
    $st = $db->prepare('INSERT INTO usuarios (nombre, correo, password_hash, rol, activo)
                        VALUES (:nombre, :correo, :hash, :rol, TRUE)');
    $st->execute([
        'nombre' => $nombre,
        'correo' => $correo,
        'hash'   => $password_hash,
        'rol'    => $rol,
    ]);
    return (int) $db->lastInsertId();
}

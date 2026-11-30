<?php
/* Modelo: actualización del hash de contraseña de un usuario (rehash automático al iniciar sesión). */

function usuarios_actualizar_password(PDO $db, int $id, string $password_hash): void
{
    $st = $db->prepare('UPDATE usuarios SET password_hash = :hash WHERE id = :id');
    $st->execute(['id' => $id, 'hash' => $password_hash]);
}
